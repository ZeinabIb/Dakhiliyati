# Workflow Filtering Verification

## ✅ Current Implementation

### 1. Administrative Officer
**What they see:**
- Unclaimed requests (status: `pending`, no `assigned_to_user_id`)
- Requests they've claimed (status: `in_progress`, `assigned_to_user_id` = their ID)
- Requests they've approved (status: `approved`, `completed_by_user_id` = their ID)

**Query Logic:**
```php
// Shows requests where:
// - administrative_officer step is pending (unclaimed) OR
// - administrative_officer step is in_progress AND assigned to current user OR
// - administrative_officer step is approved AND completed by current user
```

---

### 2. Head of Division
**What they see:**
- **ONLY** requests that have been **approved by Administrative Officer**
- AND are currently at the Head of Division step (status: `pending` or `in_progress`)

**Query Logic:**
```php
// Shows requests where:
// 1. administrative_officer step status = 'approved' ✓
// 2. head_of_division step status = 'pending' OR 'in_progress' ✓
// 3. head_of_division step assigned_to_position = 'head_of_division' ✓
```

**Additional Validation:**
- In `show()` method: Verifies Administrative Officer has approved
- In `approve()` method: Verifies Administrative Officer has approved before allowing approval

---

### 3. Secretary
**What they see:**
- **ONLY** requests that have been **approved by BOTH Administrative Officer AND Head of Division**
- AND are currently at the Secretary step (status: `pending` or `in_progress`)

**Query Logic:**
```php
// Shows requests where:
// 1. administrative_officer step status = 'approved' ✓
// 2. head_of_division step status = 'approved' ✓
// 3. secretary step status = 'pending' OR 'in_progress' ✓
// 4. secretary step assigned_to_position = 'secretary' ✓
```

**Additional Validation:**
- In `show()` method: Verifies both Administrative Officer and Head of Division have approved
- In `finalize()` method: Verifies both approvals before allowing finalization

---

## 🔄 Workflow Flow

1. **Citizen submits request** → Workflow initialized
   - All 3 steps created with status: `pending`

2. **Administrative Officer claims** → Step status: `in_progress`
   - Request visible only to claiming officer

3. **Administrative Officer approves** → Step status: `approved`
   - `moveToNextStep()` automatically:
     - Marks admin step as `approved`
     - Marks head_of_division step as `in_progress`
     - Updates document request `current_step` to `head_of_division`
   - **Result:** Request now appears in Head of Division's list

4. **Head of Division approves** → Step status: `approved`
   - `moveToNextStep()` automatically:
     - Marks head step as `approved`
     - Marks secretary step as `in_progress`
     - Updates document request `current_step` to `secretary`
   - **Result:** Request now appears in Secretary's list

5. **Secretary finalizes** → Workflow completed
   - Document marked as `ready_for_collection`

---

## 🛡️ Security & Validation

### Head of Division Protection:
- ✅ Cannot see requests until Administrative Officer approves
- ✅ Cannot approve requests that haven't been approved by Administrative Officer
- ✅ Cannot access request details if Administrative Officer hasn't approved

### Secretary Protection:
- ✅ Cannot see requests until both Administrative Officer AND Head of Division approve
- ✅ Cannot finalize requests that haven't been approved by both previous steps
- ✅ Cannot access request details if both previous steps haven't approved

---

## 🧪 Testing Checklist

### Test 1: Head of Division Visibility
- [ ] Login as Administrative Officer
- [ ] Approve a request
- [ ] Login as Head of Division
- [ ] **Expected:** The approved request should appear in Head of Division's list
- [ ] **Expected:** Only requests approved by Administrative Officer should be visible

### Test 2: Secretary Visibility
- [ ] Login as Head of Division
- [ ] Approve a request (that was already approved by Administrative Officer)
- [ ] Login as Secretary
- [ ] **Expected:** The approved request should appear in Secretary's list
- [ ] **Expected:** Only requests approved by both Administrative Officer AND Head of Division should be visible

### Test 3: Direct Access Prevention
- [ ] Login as Head of Division
- [ ] Try to access a request URL that hasn't been approved by Administrative Officer
- [ ] **Expected:** Should get 403 error: "This request has not been approved by an Administrative Officer yet."

- [ ] Login as Secretary
- [ ] Try to access a request URL that hasn't been approved by Head of Division
- [ ] **Expected:** Should get 403 error: "This request has not been approved by Head of Division yet."

---

## 📊 Database State Examples

### After Administrative Officer Approves:
```sql
-- administrative_officer step
status = 'approved'
completed_by_user_id = [officer_id]
completed_at = [timestamp]

-- head_of_division step
status = 'in_progress'  -- Automatically set by moveToNextStep()
started_at = [timestamp]
```

### After Head of Division Approves:
```sql
-- head_of_division step
status = 'approved'
completed_by_user_id = [head_id]
completed_at = [timestamp]

-- secretary step
status = 'in_progress'  -- Automatically set by moveToNextStep()
started_at = [timestamp]
```

---

## ✅ Verification Summary

- ✅ **Head of Division** only sees requests approved by Administrative Officer
- ✅ **Secretary** only sees requests approved by both Administrative Officer AND Head of Division
- ✅ Queries filter correctly based on step status
- ✅ Additional validation in `show()` methods prevents unauthorized access
- ✅ Workflow automatically moves requests between steps when approved
- ✅ Clear error messages guide users when requests aren't ready

