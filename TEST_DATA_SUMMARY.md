# Test Data Summary

## 📊 Created Test Data

### Test Citizens (7 total)

1. **Citizen 1** - No criminal records
   - Email: `citizen1@test.com`
   - Password: `password123`
   - ID: CITIZEN001
   - Location: Beirut

2. **Citizen 2** - Has 2 criminal records
   - Email: `citizen2@test.com`
   - Password: `password123`
   - ID: CITIZEN002
   - Location: North Lebanon
   - Records:
     - 2020-03-15: Theft - 6 months imprisonment
     - 2022-07-10: Assault - 1 year probation

3. **Citizen 3** - Has 1 criminal record
   - Email: `citizen3@test.com`
   - Password: `password123`
   - ID: CITIZEN003
   - Location: Sidon
   - Record: 2021-06-15: Traffic violation - Fine

4. **Citizen 4** - No criminal records
   - Email: `citizen4@test.com`
   - Password: `password123`
   - ID: CITIZEN004
   - Location: Tyre

5. **Citizen 5** - Has 2 criminal records
   - Email: `citizen5@test.com`
   - Password: `password123`
   - ID: CITIZEN005
   - Location: Jounieh
   - Records:
     - 2019-11-20: Property damage - Community service
     - 2023-02-10: Disorderly conduct - Warning

6. **Citizen 6** - No criminal records
   - Email: `citizen6@test.com`
   - Password: `password123`
   - ID: CITIZEN006
   - Location: Mount Lebanon

7. **Citizen 7** - No criminal records
   - Email: `citizen7@test.com`
   - Password: `password123`
   - ID: CITIZEN007
   - Location: Mount Lebanon

---

## 📄 Document Requests Created

**7 document requests** have been created, all ready for Administrative Officers to claim:

- All requests have **payment completed**
- All requests have **workflow initialized**
- All requests are in **pending** status (unclaimed)
- Requests are distributed across different citizens with various criminal record scenarios

---

## 🧪 Testing Scenarios

### Scenario 1: No Criminal Records
- **Citizens:** 1, 4, 6, 7
- **Test:** Verify officer marks "No criminal records" checkbox
- **Expected:** Request flows smoothly through all steps

### Scenario 2: Has Criminal Records
- **Citizens:** 2 (2 records), 3 (1 record), 5 (2 records)
- **Test:** Verify officer sees records and marks "Has criminal records"
- **Expected:** Records display correctly, request still flows through

### Scenario 3: Multiple Officers
- **Test:** Login as different Administrative Officers
- **Expected:** Only unclaimed requests visible to all, claimed requests only to claiming officer

### Scenario 4: Approval Tracking
- **Test:** Approve requests as Administrative Officer
- **Expected:** Approved requests remain visible for tracking

---

## 🚀 Quick Test Commands

### View All Requests
```bash
php artisan tinker
```

```php
DocumentRequest::with('user')->get()->map(function($r) {
    return [
        'code' => $r->process_code,
        'citizen' => $r->user->name,
        'status' => $r->status,
        'has_records' => $r->user->criminalRecords->count()
    ];
});
```

### Reset All Requests (if needed)
```php
DocumentRequest::truncate();
App\Models\WorkflowStep::truncate();
// Then run seeder again
```

### Create More Requests
```bash
php artisan db:seed --class=WorkflowTestSeeder
```

---

## 📋 Current Status

After running the seeder:
- ✅ 7 citizens created
- ✅ 7 document requests created
- ✅ All requests have workflow steps initialized
- ✅ All requests are ready to be claimed by Administrative Officers
- ✅ Mix of citizens with and without criminal records

---

## 🎯 Next Steps

1. **Login as Administrative Officer** (`moiuser1` / `password123`)
2. **Go to:** Administrative Officer workflow page
3. **You should see:** 7 requests available to claim
4. **Test the workflow:**
   - Claim different requests
   - Check criminal records (some have, some don't)
   - Approve and forward
   - Track approved requests

---

## 💡 Tips

- **Citizens 1, 4, 6, 7** have no records - good for testing "clean" cases
- **Citizens 2, 3, 5** have records - good for testing record display
- **Citizen 2** has the most serious records - good for edge case testing
- All requests are unclaimed, so multiple officers can test claiming simultaneously

