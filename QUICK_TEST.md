# Quick Testing Guide

## 🚀 Fast Setup (5 minutes)

### Step 1: Seed Test Data
```bash
# Seed roles and MOI users
php artisan db:seed

# Seed test citizens and document requests
php artisan db:seed --class=WorkflowTestSeeder
```

### Step 2: Login Credentials

**MOI Users (Administrative Officer, Head of Division, Secretary):**
- **Username:** `moiuser1` / **Password:** `password123` (Administrative Officer)
- **Username:** `moiuser3` / **Password:** `password123` (Second Administrative Officer - for testing claiming)
- **Username:** `moiuser2` / **Password:** `password123` (Head of Division)
- **Username:** `secretary` / **Password:** `password123` (Secretary)

**⚠️ Important:** Admin login uses **username**, not email!

**Test Citizens (created by seeder):**
- Email: `citizen1@test.com` (No criminal records)
- Password: `password123`

- Email: `citizen2@test.com` (Has criminal records)
- Password: `password123`

---

## 🧪 Quick Test Flow

### 1. Test as Administrative Officer

1. **Login:** 
   - **Username:** `moiuser1` (NOT email!)
   - **Password:** `password123`
   - **Note:** Admin login uses username, not email
2. **Go to:** Admin Panel → **Administrative Officer** (sidebar)
3. **You should see:** 2 test requests ready to claim
4. **Click:** "Claim & Review" on one request
5. **Click:** "Claim This Request" button
6. **Check:** Criminal records display (if any)
7. **Check/Uncheck:** "Has criminal records" checkbox
8. **Click:** "Approve & Forward to Head of Division"

✅ **Expected:** Request disappears from list, moves to next step

---

### 2. Test as Head of Division

1. **Stay logged in** (or login as `moiuser2@dakhiliyati.com`)
2. **Go to:** Admin Panel → **Head of Division** (sidebar)
3. **You should see:** The request you just approved
4. **Click:** "Review & Approve"
5. **Review:** All information displayed
6. **Click:** "Approve & Forward to Secretary"

✅ **Expected:** Request moves to Secretary queue

---

### 3. Test as Secretary

1. **Go to:** Admin Panel → **Secretary** (sidebar)
2. **You should see:** The request ready for finalization
3. **Click:** "Finalize Document"
4. **Click:** "Finalize & Mark Ready for Collection"

✅ **Expected:** Reference number generated, status = ready_for_collection

---

### 4. Test as Citizen

1. **Login:** `citizen1@test.com` / `password123`
2. **Go to:** Documents → View your request
3. **You should see:** ✅ "Ready for Collection!" banner

✅ **Expected:** Green success banner, reference number, all steps completed

---

## 🔍 Verify Everything Works

### Check Request Status
```bash
php artisan tinker
```

```php
$request = DocumentRequest::latest()->first();
$request->status; // Should be 'ready_for_collection'
$request->reference_number; // Should have a value
$request->workflowSteps()->get(); // Should show all steps as approved
```

### Check Criminal Records
```php
$user = User::where('email', 'citizen2@test.com')->first();
$user->criminalRecords; // Should show 2 records
```

---

## 🐛 Common Issues

### "No requests showing"
- Check if workflow was initialized: `DocumentRequest::latest()->first()->workflowSteps`
- Verify user has `moi-user` role
- Clear cache: `php artisan route:clear`

### "Can't claim request"
- Make sure you're logged in as MOI User
- Check if request is already claimed by another officer
- Try logging in as a different MOI user

### "Routes not found"
- Run: `php artisan route:list | grep workflow`
- Clear route cache: `php artisan route:clear`

---

## 📝 Test Checklist

- [ ] MOI User can see unclaimed requests
- [ ] Only one officer can claim a request
- [ ] Claimed request disappears from other officers
- [ ] Criminal records display correctly
- [ ] Administrative Officer can approve
- [ ] Head of Division can see and approve
- [ ] Secretary can finalize
- [ ] Reference number is generated
- [ ] Citizen sees "Ready for Collection"
- [ ] All workflow steps show in citizen view

---

## 🎯 Next Steps

Once basic flow works:
1. Test "Return for Correction" feature
2. Test with multiple requests simultaneously
3. Test edge cases (already claimed, etc.)
4. Verify all validations work
5. Test with real data

For detailed testing instructions, see `TESTING_GUIDE.md`

