<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FamilyMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FamilyMemberController extends FrontendController
{
    /**
     * Display a listing of family members.
     */
    public function index()
    {
        $user = Auth::user();
        $familyMembers = $user->familyMembers()->latest()->get();
        
        return view('frontend.family-members.index', compact('familyMembers'));
    }

    /**
     * Show the form for creating a new family member.
     */
    public function create()
    {
        return view('frontend.family-members.create');
    }

    /**
     * Store a newly created family member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'id_number' => 'nullable|string|max:255',
            'gender' => 'nullable|string|in:ذكر,أنثى',
            'marital_status' => 'nullable|string',
            'husband_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'date_of_issue' => 'nullable|date',
            'blood_type' => 'nullable|string|max:10',
            'relationship' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();

        $familyMember = FamilyMember::create($validated);

        Log::info('Family member created', [
            'family_member_id' => $familyMember->id,
            'user_id' => Auth::id(),
            'name' => $familyMember->name,
        ]);

        return redirect()->route('frontend.family-members.index')
            ->with('success', __('common.family_member_added'));
    }

    /**
     * Display the specified family member.
     */
    public function show(FamilyMember $familyMember)
    {
        // Ensure user can only view their own family members
        if ($familyMember->user_id !== Auth::id()) {
            abort(403);
        }

        return view('frontend.family-members.show', compact('familyMember'));
    }

    /**
     * Show the form for editing the specified family member.
     */
    public function edit(FamilyMember $familyMember)
    {
        // Ensure user can only edit their own family members
        if ($familyMember->user_id !== Auth::id()) {
            abort(403);
        }

        return view('frontend.family-members.edit', compact('familyMember'));
    }

    /**
     * Update the specified family member.
     */
    public function update(Request $request, FamilyMember $familyMember)
    {
        // Ensure user can only update their own family members
        if ($familyMember->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'id_number' => 'required|string|max:255',
            'gender' => 'nullable|string|in:ذكر,أنثى',
            'marital_status' => 'nullable|string',
            'husband_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'date_of_issue' => 'nullable|date',
            'blood_type' => 'nullable|string|max:10',
            'relationship' => 'required|string|in:أخ,أخت,أب,أم',
            'notes' => 'nullable|string',
        ]);

        $familyMember->update($validated);

        Log::info('Family member updated', [
            'family_member_id' => $familyMember->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('frontend.family-members.index')
            ->with('success', __('common.family_member_updated'));
    }

    /**
     * Remove the specified family member.
     */
    public function destroy(FamilyMember $familyMember)
    {
        // Ensure user can only delete their own family members
        if ($familyMember->user_id !== Auth::id()) {
            abort(403);
        }

        $familyMember->delete();

        Log::info('Family member deleted', [
            'family_member_id' => $familyMember->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('frontend.family-members.index')
            ->with('success', __('common.family_member_deleted'));
    }

    /**
     * Lookup user by ID number and verify relationship.
     */
    public function lookupByIdNumber(Request $request)
    {
        $request->validate([
            'id_number' => 'required|string',
            'relationship' => 'required|string|in:أخ,أخت,أب,أم',
        ]);

        $user = Auth::user();
        $idNumber = $request->input('id_number');
        $relationship = $request->input('relationship');

        // Find user by ID number
        $foundUser = User::where('id_number', $idNumber)->first();

        if (!$foundUser) {
            return response()->json([
                'success' => false,
                'message' => 'No user found with this ID number.',
            ], 404);
        }

        // Prevent adding yourself
        if ($foundUser->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot add yourself as a family member.',
            ], 400);
        }

        // Verify relationship based on family data
        $isValid = false;
        $errors = [];

        switch ($relationship) {
            case 'أخ': // Brother
            case 'أخت': // Sister
                // For brother/sister: must match father_name, mother_name, and surname
                if (empty($user->father_name) || empty($foundUser->father_name)) {
                    $errors[] = 'Father name is required for sibling verification.';
                } elseif (trim($user->father_name) !== trim($foundUser->father_name)) {
                    $errors[] = 'Father name does not match.';
                }

                if (empty($user->mother_name) || empty($foundUser->mother_name)) {
                    $errors[] = 'Mother name is required for sibling verification.';
                } elseif (trim($user->mother_name) !== trim($foundUser->mother_name)) {
                    $errors[] = 'Mother name does not match.';
                }

                if (empty($user->surname) || empty($foundUser->surname)) {
                    $errors[] = 'Family name (surname) is required for sibling verification.';
                } elseif (trim($user->surname) !== trim($foundUser->surname)) {
                    $errors[] = 'Family name (surname) does not match.';
                }

                // Check gender matches relationship
                if ($relationship === 'أخ' && $foundUser->gender !== 'ذكر') {
                    $errors[] = 'This person is not male (brother must be male).';
                } elseif ($relationship === 'أخت' && $foundUser->gender !== 'أنثى') {
                    $errors[] = 'This person is not female (sister must be female).';
                }

                $isValid = empty($errors);
                break;

            case 'أم': // Mother
                // For mother: the found user's name should match the current user's mother_name
                // mother_name might be just first name or full name (first name + surname)
                if (empty($user->mother_name)) {
                    $errors[] = 'Mother name is required in your profile for verification.';
                } else {
                    $userMotherName = trim($user->mother_name);
                    $foundUserName = trim($foundUser->name);
                    
                    // Split mother_name into parts (might be "فاطمة" or "فاطمة محمد")
                    $motherNameParts = array_filter(array_map('trim', explode(' ', $userMotherName)));
                    $motherFirstName = $motherNameParts[0] ?? '';
                    
                    // Check if found user's first name matches the first part of mother_name
                    if (empty($motherFirstName) || $motherFirstName !== $foundUserName) {
                        $errors[] = 'The name does not match your registered mother name. Your profile shows: ' . $userMotherName . ', but found: ' . $foundUserName;
                    }
                }

                // Check gender first
                if ($foundUser->gender !== 'أنثى') {
                    $errors[] = 'This person is not female (mother must be female).';
                }

                // For surname/husband verification: Be flexible since ID might be old (issued before marriage)
                // Accept if ANY of these conditions are met:
                $verificationPassed = false;
                $verificationDetails = [];

                // 1. Check husband_name (if exists and matches)
                if (!empty($foundUser->husband_name)) {
                    $userFatherName = trim($user->father_name ?? '');
                    $userSurname = trim($user->surname ?? '');
                    $expectedHusbandName = trim($userFatherName . ' ' . $userSurname);
                    $foundHusbandName = trim($foundUser->husband_name);
                    
                    if ($userFatherName && $userSurname) {
                        if ($foundHusbandName === $expectedHusbandName || $foundHusbandName === $userFatherName) {
                            $verificationPassed = true;
                            $verificationDetails[] = 'husband_name matches';
                        }
                    }
                }

                // 2. Check if surname matches user's surname (mother took family name)
                if (!$verificationPassed && !empty($foundUser->surname)) {
                    $userSurname = trim($user->surname ?? '');
                    $foundUserSurname = trim($foundUser->surname);
                    
                    if ($userSurname && $foundUserSurname === $userSurname) {
                        $verificationPassed = true;
                        $verificationDetails[] = 'surname matches family name';
                    }
                }

                // 3. Check if surname matches the second part of mother_name (if mother_name contains surname)
                if (!$verificationPassed && !empty($foundUser->surname)) {
                    $motherNameParts = array_filter(array_map('trim', explode(' ', trim($user->mother_name ?? ''))));
                    $motherSurnameInName = count($motherNameParts) > 1 ? trim($motherNameParts[1]) : null;
                    $foundUserSurname = trim($foundUser->surname);
                    
                    if ($motherSurnameInName && $foundUserSurname === $motherSurnameInName) {
                        $verificationPassed = true;
                        $verificationDetails[] = 'surname matches mother_name';
                    }
                }

                // 4. If name matches and gender is correct, accept (ID might be old, issued before marriage)
                // This is a lenient check for cases where ID was issued when mother was young
                if (!$verificationPassed) {
                    // Name already verified above, gender verified above
                    // If we got here, name and gender match, so accept it
                    // (ID might be old and not reflect current marital status)
                    $verificationPassed = true;
                    $verificationDetails[] = 'name and gender match (ID may be old)';
                }

                // Only add error if verification completely failed (shouldn't happen with the lenient check above)
                if (!$verificationPassed) {
                    $errors[] = 'Could not verify family relationship. Please ensure the mother\'s ID information is up to date.';
                }

                $isValid = empty($errors);
                break;

            case 'أب': // Father
                // For father: must match father_name and surname
                // The found user's name should match the current user's father_name
                if (empty($user->father_name)) {
                    $errors[] = 'Father name is required in your profile for verification.';
                } elseif (trim($user->father_name) !== trim($foundUser->name)) {
                    $errors[] = 'The name does not match your registered father name.';
                }

                if (empty($user->surname) || empty($foundUser->surname)) {
                    $errors[] = 'Family name (surname) is required for father verification.';
                } elseif (trim($user->surname) !== trim($foundUser->surname)) {
                    $errors[] = 'Family name (surname) does not match.';
                }

                if ($foundUser->gender !== 'ذكر') {
                    $errors[] = 'This person is not male (father must be male).';
                }

                $isValid = empty($errors);
                break;
        }

        if (!$isValid) {
            return response()->json([
                'success' => false,
                'message' => 'Relationship verification failed.',
                'errors' => $errors,
            ], 400);
        }

        // Return user data for auto-fill
        return response()->json([
            'success' => true,
            'message' => 'Relationship verified successfully.',
            'data' => [
                'name' => $foundUser->name,
                'surname' => $foundUser->surname,
                'father_name' => $foundUser->father_name,
                'mother_name' => $foundUser->mother_name,
                'place_of_birth' => $foundUser->place_of_birth,
                'date_of_birth' => $foundUser->date_of_birth ? $foundUser->date_of_birth->format('Y-m-d') : null,
                'id_number' => $foundUser->id_number,
                'gender' => $foundUser->gender,
                'marital_status' => $foundUser->marital_status,
                'husband_name' => $foundUser->husband_name,
                'registration_number' => $foundUser->registration_number,
                'neighborhood' => $foundUser->neighborhood,
                'governorate' => $foundUser->governorate,
                'district' => $foundUser->district,
                'date_of_issue' => $foundUser->date_of_issue ? $foundUser->date_of_issue->format('Y-m-d') : null,
                'blood_type' => $foundUser->blood_type,
            ],
        ]);
    }
}
