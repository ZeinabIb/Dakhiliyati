# Troubleshooting: Empty Document Requests

## ✅ System Status

The system is working correctly:
- **2 document requests** exist in the database
- **Workflow steps** are properly configured with positions
- **Query logic** is correct and finds the requests

## 🔍 Verification Steps

### 1. Check Your Login

Make sure you're logged in as the correct user:

- **Username:** `moiuser1` (NOT email!)
- **Password:** `password123`
- **Position:** Must be `administrative_officer`

### 2. Verify Your Position

After logging in, check your position:

```php
// In tinker or check database
User::where('username', 'moiuser1')->first()->position
// Should return: "administrative_officer"
```

### 3. Check the Route

Navigate to:
```
/admin/workflow/administrative-officer
```

Or click "Administrative Officer" in the admin sidebar.

### 4. Verify Requests Exist

Run this to check:
```bash
php artisan tinker
```

Then:
```php
$user = User::where('username', 'moiuser1')->first();
$count = DocumentRequest::whereHas('workflowSteps', function($q) {
    $q->where('step_name', 'administrative_officer')
      ->where('assigned_to_position', 'administrative_officer')
      ->where('status', 'pending')
      ->whereNull('assigned_to_user_id');
})->count();
echo "Unclaimed requests: " . $count;
// Should show: 2
```

## 🐛 Common Issues

### Issue 1: Wrong User Logged In

**Symptom:** No requests showing, but requests exist in database

**Solution:** 
- Logout and login again with `moiuser1` / `password123`
- Make sure you're using **username**, not email

### Issue 2: User Doesn't Have Position

**Symptom:** 403 error or empty page

**Solution:**
```bash
php artisan tinker
```

```php
$user = User::where('username', 'moiuser1')->first();
$user->position = 'administrative_officer';
$user->save();
```

### Issue 3: Requests Already Claimed

**Symptom:** Requests exist but don't show

**Solution:** Check if they're claimed by someone else:
```php
DocumentRequest::first()->workflowSteps()->where('step_name', 'administrative_officer')->first()->assigned_to_user_id
```

If not NULL, reset it:
```php
$step = DocumentRequest::first()->workflowSteps()->where('step_name', 'administrative_officer')->first();
$step->assigned_to_user_id = null;
$step->status = 'pending';
$step->save();
```

### Issue 4: Workflow Steps Missing Position

**Symptom:** Requests exist but query doesn't find them

**Solution:** Update workflow steps:
```php
App\Models\WorkflowStep::where('step_name', 'administrative_officer')
    ->whereNull('assigned_to_position')
    ->update(['assigned_to_position' => 'administrative_officer']);
```

## 🚀 Quick Fix Commands

### Reset All Workflow Steps Positions
```bash
php artisan tinker
```

```php
App\Models\WorkflowStep::where('step_name', 'administrative_officer')->update(['assigned_to_position' => 'administrative_officer']);
App\Models\WorkflowStep::where('step_name', 'head_of_division')->update(['assigned_to_position' => 'head_of_division']);
App\Models\WorkflowStep::where('step_name', 'secretary')->update(['assigned_to_position' => 'secretary']);
```

### Reset All User Positions
```php
User::where('email', 'moiuser1@dakhiliyati.com')->update(['position' => 'administrative_officer']);
User::where('email', 'moiuser2@dakhiliyati.com')->update(['position' => 'head_of_division']);
User::where('email', 'secretary@dakhiliyati.com')->update(['position' => 'secretary']);
```

### Create New Test Requests
```bash
php artisan db:seed --class=WorkflowTestSeeder
```

## 📊 Current Status

Based on system check:
- ✅ 2 document requests exist
- ✅ Workflow steps have positions set
- ✅ Query finds the requests correctly
- ✅ User `moiuser1` has position `administrative_officer`

**If you still see empty requests:**
1. Clear browser cache
2. Logout and login again
3. Check browser console for JavaScript errors
4. Check Laravel logs: `storage/logs/laravel.log`

## 🎯 Expected Behavior

When you login as `moiuser1` and go to Administrative Officer page, you should see:

```
Pending Requests
┌─────────────────┬──────────────┬──────────┬─────────────┬─────────┬─────────┐
│ Process Code    │ Citizen Name │ ID Number│ Request Date│ Status  │ Actions │
├─────────────────┼──────────────┼──────────┼─────────────┼─────────┼─────────┤
│ CR-DE8F0461     │ Test Citizen │ CITIZEN  │ 2025-11-23  │Available│ Claim & │
│                 │ One          │ 001      │             │         │ Review  │
├─────────────────┼──────────────┼──────────┼─────────────┼─────────┼─────────┤
│ CR-AEB953FF     │ Test Citizen │ CITIZEN  │ 2025-11-23  │Available│ Claim & │
│                 │ Two          │ 002      │             │         │ Review  │
└─────────────────┴──────────────┴──────────┴─────────────┴─────────┴─────────┘
```

If you see "No pending requests" instead, follow the troubleshooting steps above.

