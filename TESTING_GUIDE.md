# Document Approval Cycle - Testing Guide

This guide will help you test the complete document approval workflow.

## Prerequisites

1. **Seed the database** with roles and test users:
```bash
php artisan db:seed
```

2. **Create a test citizen** (if not already exists):
   - Register a new citizen through the frontend, OR
   - Use the admin panel to create a citizen user

## Test Accounts

After running seeders, you'll have these test accounts:

### MOI Users (Administrative Officers, Head of Division, Secretary)
- **Username:** `moiuser1` / **Password:** `password123`
- **Position:** Administrative Officer
- **Role:** MOI User

- **Username:** `moiuser2` / **Password:** `password123`
- **Position:** Head of Division
- **Role:** MOI User

- **Username:** `secretary` / **Password:** `password123`
- **Position:** Secretary
- **Role:** MOI User

**⚠️ Important:** Admin login uses **username**, not email!

### Admin
- **Email:** `admin1@dakhiliyati.com`
- **Password:** `password123`

### Citizen (Create manually or register)
You'll need to create a citizen account to request documents.

---

## Step-by-Step Testing

### Step 1: Create a Document Request (As Citizen)

1. **Login as a citizen** (register if needed)
2. **Navigate to:** Request Criminal Record Certificate
3. **Complete the request** and make payment
4. **Note the Process Code** - you'll need this to track it

**Expected Result:**
- Request is created with status `pending`
- Process code is generated
- Payment is processed
- Request appears in workflow system

---

### Step 2: Test Administrative Officer Workflow

#### 2.1 View Available Requests

1. **Login as MOI User 1:** 
   - **Username:** `moiuser1` (NOT email!)
   - **Password:** `password123`
   - **Note:** Admin login uses username, not email
2. **Navigate to:** Admin Panel → **Administrative Officer** (in sidebar)
3. **You should see:**
   - The request you just created
   - Status: "Available" (unclaimed)
   - Process code visible

#### 2.2 Claim a Request

1. **Click "Claim & Review"** on the request
2. **You should see:**
   - Request details page
   - Yellow warning box saying "You need to claim this request first"
   - "Claim This Request" button

3. **Click "Claim This Request"**
4. **Expected Result:**
   - Success message: "Request claimed successfully"
   - Request details page loads
   - Criminal records section is visible

#### 2.3 Check Criminal Records

1. **On the request details page**, you'll see:
   - Citizen information (name, ID number, etc.)
   - Criminal Records Check section
   - Either "No Criminal Records Found" OR list of records

2. **To test with records:**
   - Go to admin panel → Users → Citizens
   - Find the citizen who made the request
   - Add criminal records to that user (if needed)

3. **Verify the records display correctly**

#### 2.4 Approve and Forward

1. **Check/uncheck** "This citizen has criminal records" based on what you see
2. **Add optional notes** (e.g., "Records verified in ISF database")
3. **Click "Approve & Forward to Head of Division"**
4. **Expected Result:**
   - Success message
   - Redirected to Administrative Officer index
   - Request disappears from your list (moved to next step)

#### 2.5 Test Claiming from Another Officer

1. **Login as MOI User 2:** 
   - **Username:** `moiuser2` (NOT email!)
   - **Password:** `password123`
2. **Navigate to:** Administrative Officer page
3. **Expected Result:**
   - The request you just claimed should NOT appear (it's claimed by Officer 1)
   - Only unclaimed requests should be visible

---

### Step 3: Test Head of Division Workflow

1. **Login as MOI User 1 or 2** (any MOI user can act as Head of Division)
2. **Navigate to:** Admin Panel → **Head of Division** (in sidebar)
3. **You should see:**
   - The request forwarded from Administrative Officer
   - Shows who reviewed it (Administrative Officer name)
   - Criminal records status

4. **Click "Review & Approve"**
5. **Review the information:**
   - Citizen details
   - Administrative Officer's review notes
   - Criminal records status

6. **Add optional notes** (e.g., "Approved for issuance")
7. **Click "Approve & Forward to Secretary"**
8. **Expected Result:**
   - Success message
   - Request moves to Secretary queue

---

### Step 4: Test Secretary Workflow

1. **Stay logged in as MOI User** (or login as another MOI user)
2. **Navigate to:** Admin Panel → **Secretary** (in sidebar)
3. **You should see:**
   - The request forwarded from Head of Division
   - Complete review history

4. **Click "Finalize Document"**
5. **Review all information:**
   - Citizen details
   - Review summary (who approved at each step)
   - Criminal records status

6. **Add final notes** (optional)
7. **Click "Finalize & Mark Ready for Collection"**
8. **Expected Result:**
   - Success message
   - Reference number is generated
   - Document status changes to "ready_for_collection"

---

### Step 5: Verify Citizen View

1. **Login as the citizen** who made the request
2. **Navigate to:** Documents → View Request Details
3. **You should see:**
   - ✅ Green banner: "Ready for Collection!"
   - Reference number displayed
   - All workflow steps marked as completed
   - Progress bar at 100%

---

## Testing Edge Cases

### Test 1: Return for Correction

1. **As Administrative Officer:**
   - Claim a request
   - Click "Return for Correction"
   - Enter a reason
   - Submit

2. **Expected Result:**
   - Request is returned
   - Status changes to "returned"
   - Citizen can see rejection reason

### Test 2: Multiple Officers Trying to Claim Same Request

1. **Open two browser windows:**
   - Window 1: Login as MOI User 1
   - Window 2: Login as MOI User 2

2. **Both navigate to Administrative Officer page**
3. **Both see the same unclaimed request**
4. **Officer 1 clicks "Claim & Review" and claims it**
5. **Officer 2 tries to view the same request**
6. **Expected Result:**
   - Officer 2 sees "This request has been claimed by another officer"
   - Request disappears from Officer 2's list

### Test 3: Criminal Records Display

1. **Create a citizen with criminal records:**
   - Go to Admin → Users → Citizens
   - Find or create a citizen
   - Add criminal records to that user

2. **Request a document as that citizen**
3. **As Administrative Officer, claim and review**
4. **Expected Result:**
   - Criminal records table displays
   - Checkbox for "has criminal records" is pre-checked
   - Records show judgment date, court name, crime type

---

## Quick Test Checklist

- [ ] Citizen can create document request
- [ ] Request appears in Administrative Officer queue
- [ ] Multiple officers can see unclaimed requests
- [ ] Only one officer can claim a request
- [ ] Claimed request disappears from other officers' views
- [ ] Criminal records display correctly
- [ ] Administrative Officer can approve and forward
- [ ] Request appears in Head of Division queue
- [ ] Head of Division can approve and forward
- [ ] Request appears in Secretary queue
- [ ] Secretary can finalize document
- [ ] Reference number is generated
- [ ] Citizen sees "Ready for Collection" status
- [ ] Return for correction works
- [ ] All workflow steps show in citizen view

---

## Troubleshooting

### Request not appearing in Administrative Officer queue?
- Check if workflow was initialized: `php artisan tinker` → `DocumentRequest::latest()->first()->workflowSteps`
- Verify request status is `ministry_review`
- Check if user has `moi-user` role

### Can't claim request?
- Verify you're logged in as MOI User
- Check if request is already claimed by someone else
- Verify the workflow step exists

### Criminal records not showing?
- Check if user has criminal records: `User::find(X)->criminalRecords`
- Verify the relationship is loaded in controller

### Routes not working?
- Run: `php artisan route:list | grep workflow`
- Clear cache: `php artisan route:clear`
- Check if routes are in `routes/admin.php`

---

## Database Queries for Testing

### Check request status:
```php
php artisan tinker
$request = DocumentRequest::latest()->first();
$request->status;
$request->current_step;
$request->workflowSteps;
```

### Add criminal record to user:
```php
php artisan tinker
$user = User::where('email', 'citizen@example.com')->first();
CriminalRecord::create([
    'user_id' => $user->id,
    'judgment_date' => now()->subYears(2),
    'court_name' => 'Beirut Court',
    'crime_type_and_sentence' => 'Theft - 6 months'
]);
```

### Check workflow steps:
```php
php artisan tinker
$request = DocumentRequest::latest()->first();
$request->workflowSteps()->get();
```

---

## Next Steps After Testing

Once testing is complete:
1. Verify all edge cases work
2. Test with real data
3. Add any missing validations
4. Test performance with multiple requests
5. Verify email notifications (if implemented)

