# Feedback System - Simplified Specification

## Overview
This document provides a specification for a simple, two-sided feedback system in the Dakhiliyati platform. Citizens submit feedback requests, which are received by administrators. Administrators then assign each feedback to appropriate role-based users (Mayor, Mukhtar, MOI User, etc.) who can respond either within the system or via email.

---

## System Roles
Based on your system, the following roles exist:
- **Super Admin** - Full system access
- **Admin** - System administrators
- **Mayor** - Mayors who can approve and manage documents
- **Mukhtar** - Mukhtars who process and verify local documents
- **MOI User** - Ministry of Interior users who manage citizen documents
- **Citizen** - Regular citizens who submit feedback

---

## 1. Citizen Panel (Frontend) Features

### 1.1 Feedback Submission Page
**Location:** `/feedback` or `/feedback/submit`

#### 1.1.1 Feedback Form Fields
- **Feedback Type** (Required, Dropdown):
  - Complaint
  - Suggestion
  - Inquiry
  - Service Request
  - General Feedback
  - Other

- **Subject/Title** (Required, Text Input, Max 200 characters):
  - Brief summary of the feedback

- **Message/Description** (Required, Textarea, Min 20 characters, Max 2000 characters):
  - Detailed description of the feedback
  - Character counter showing remaining characters

- **Category** (Optional, Dropdown):
  - Document Services
  - Digital Card
  - Account Issues
  - Payment Issues
  - Technical Issues
  - Service Quality
  - Other

- **Related Service** (Optional, Dropdown):
  - Link to specific services (Document Requests, Digital Card, Appointments)
  - Shows only services the user has interacted with

- **Attachments** (Optional, File Upload):
  - Allow up to 3 files
  - Maximum file size: 5MB per file
  - Allowed types: PDF, JPG, PNG, DOC, DOCX
  - Preview uploaded files before submission

#### 1.1.2 User Interface
- Simple, clean form layout
- Real-time validation with clear error messages
- Success confirmation with unique reference number
- Reference number displayed after submission for tracking

---

### 1.2 My Feedback History Page
**Location:** `/feedback/my-feedback` or `/feedback/history`

#### 1.2.1 Feedback List View
- **Feedback Cards** displaying:
  - Reference Number (clickable to view details)
  - Feedback Type (with icon)
  - Subject/Title
  - Submission Date & Time
  - Current Status:
    - Pending (Yellow) - Awaiting admin assignment
    - Assigned (Blue) - Assigned to a user, awaiting response
    - In Progress (Orange) - Being handled
    - Resolved (Green) - Issue resolved
    - Closed (Gray) - Feedback closed
  
  - Assigned To (Role/User name, if assigned)
  - Response Indicator (badge if there are responses)
  - Quick Action: View Details

- **Filtering Options**:
  - Filter by Status (All, Pending, Assigned, In Progress, Resolved, Closed)
  - Filter by Type
  - Search by Reference Number or Subject

- **Sorting Options**:
  - Sort by Date (Newest First, Oldest First)
  - Sort by Status

#### 1.2.2 Individual Feedback Detail View
**Location:** `/feedback/{id}`

**Display Information:**
- **Feedback Header**:
  - Reference Number (prominently displayed)
  - Status Badge
  - Submission Date & Time
  - Last Updated Date
  
- **Feedback Content**:
  - Feedback Type
  - Category (if set)
  - Subject
  - Full Message/Description
  - Related Service (if linked)
  - Attachments (downloadable)
  
- **Assignment Information**:
  - Assigned To (Role and User name, if assigned)
  - Assignment Date
  
- **Responses Section**:
  - All responses displayed chronologically
  - Response from (Role/User name)
  - Response date & time
  - Response message
  - Response type indicator (System Response / Email Sent)
  - Attachments (if any)
  
- **User Actions**:
  - **Add Follow-up Comment**: Allow users to add additional information
  - **Close Feedback**: Mark as resolved from user side (if no active assignment)

---

### 1.3 Navigation & Access
- **Feedback Link in Sidebar**: 
  - "Feedback" menu item in citizen panel navigation
  - Shows count of unread responses (if any)
  
- **Quick Submit Button** (Optional):
  - Floating button on pages for quick feedback submission

---

## 2. Admin Panel Features

### 2.1 Feedback Management Page
**Location:** `/admin/feedback`

#### 2.1.1 Feedback List View
**Table/List Display with Columns:**
- **Reference Number** (clickable, unique ID)
- **Type** (with icon and color coding)
- **Subject** (truncated, full on hover)
- **Citizen Name** (or "Anonymous" if submitted anonymously)
- **Category** (if set)
- **Status** (with badge):
  - Pending - Not yet assigned
  - Assigned - Assigned to a user
  - In Progress - Being handled
  - Resolved - Issue resolved
  - Closed - Feedback closed
  
- **Assigned To** (Role/User name, or "Unassigned")
- **Submitted Date** (with relative time, e.g., "2 hours ago")
- **Last Updated** (with relative time)
- **Actions** (View, Assign, Respond, Delete)

#### 2.1.2 Filtering & Search
- **Filter Options**:
  - Status (Multi-select: Pending, Assigned, In Progress, Resolved, Closed)
  - Type (Multi-select)
  - Category (Multi-select)
  - Assigned To (Dropdown: All, Unassigned, Specific Role, Specific User)
  - Date Range (From/To date pickers)
  - Search (by Reference Number, Subject, Message content, Citizen name)

#### 2.1.3 Quick Actions
- **Bulk Actions** (when items selected):
  - Assign to Role/User (bulk)
  - Change Status (bulk)
  - Delete Selected (with confirmation)

---

### 2.2 Individual Feedback Detail View
**Location:** `/admin/feedback/{id}`

#### 2.2.1 Feedback Information Panel
**Left Side - Feedback Details:**
- **Header Section**:
  - Reference Number (large, copyable)
  - Status Badge (editable dropdown)
  - Quick Actions (Assign, Respond, Close, Delete)
  
- **Citizen Information**:
  - Name (or "Anonymous")
  - Email (if available and not anonymous)
  - Phone (if available and not anonymous)
  - User ID (link to user profile)
  - Total Feedback Count from this user
  
- **Feedback Content**:
  - Type (with icon)
  - Category
  - Subject
  - Full Message (formatted)
  - Related Service (if linked, with link to service)
  - Attachments (downloadable, preview available)
  - Submission Date & Time
  - Last Updated Date & Time

#### 2.2.2 Assignment Section
**Assignment Panel:**
- **Current Assignment**:
  - Currently Assigned To (Role/User name, or "Unassigned")
  - Assignment Date
  - Assigned By (Admin name)
  
- **Assign Feedback**:
  - **Assign to Role** (Dropdown):
    - Mayor
    - Mukhtar
    - MOI User
    - Admin
    - Super Admin
    - Unassign
  
  - **Assign to Specific User** (Dropdown, filtered by selected role):
    - Shows list of users with selected role
    - "Any user with this role" option (for role-based assignment)
  
  - **Assignment Notes** (Optional, Textarea):
    - Internal notes about why this assignment was made
    - Only visible to admins
  
  - **Assign Button**: Save assignment

- **Assignment History**:
  - Timeline showing all assignment changes
  - Who assigned, when, to whom
  - Assignment notes (if any)

#### 2.2.3 Admin Response Section
**Response Form:**
- **Response Type** (Radio):
  - **System Response** - Response visible in system to citizen
  - **Email Response** - Send response via email only (not visible in system)
  - **Both** - Response in system + email sent

- **Response Message** (Textarea):
  - For System Response: Visible to citizen in their feedback view
  - For Email Response: Content of email sent to citizen
  - For Both: Same message used for both

- **Email Settings** (if Email Response or Both selected):
  - Email Subject (auto-filled from feedback subject, editable)
  - Email Recipient (auto-filled from citizen email, editable)
  - CC/BCC (optional)
  - Attach Files (optional, for email)

- **Response Actions**:
  - Change Status (dropdown) - Optional, can change status when responding
  - Save Response

- **Response History**:
  - All previous responses displayed chronologically
  - Response type indicator (System / Email / Both)
  - Admin name, date, message
  - Email status (if email was sent: Sent / Failed)
  - Editable/Deletable (with permissions)

---

### 2.3 Assignment Workflow

#### 2.3.1 Initial Assignment Flow
1. **Citizen submits feedback** → Status: "Pending", Assigned To: "Unassigned"
2. **Admin reviews feedback** → Decides which role/user should handle it
3. **Admin assigns feedback** → 
   - Selects Role (e.g., "MOI User")
   - Optionally selects specific User with that role
   - Or leaves as "Any user with this role" (role-based assignment)
4. **Status changes** → "Assigned"
5. **Assigned user receives notification** (if specific user assigned) or users with that role can see it in their queue

#### 2.3.2 Response Flow
1. **Assigned user responds**:
   - Option A: Responds within system → Response visible to citizen, Status: "In Progress" or "Resolved"
   - Option B: Responds via email → Email sent, Status updated, Response logged as "Email Response"
   - Option C: Both → Response in system + email sent

2. **Citizen can add follow-up** → Status may change back to "In Progress"

3. **Admin can reassign** if needed → Change assignment to different role/user

---

## 3. Database Schema Requirements

### 3.1 Feedback Table
```sql
- id (Primary Key)
- reference_number (Unique, Auto-generated, e.g., "FB-2024-001234")
- user_id (Foreign Key, Nullable for anonymous)
- type (Enum: complaint, suggestion, inquiry, service_request, general, other)
- category (String, Nullable)
- subject (String, Max 200)
- message (Text, Max 2000)
- status (Enum: pending, assigned, in_progress, resolved, closed)
- related_service (String, Nullable)
- is_anonymous (Boolean, Default: false)
- assigned_to_role (String, Nullable - role slug: mayor, mukhtar, moi-user, admin, super-admin)
- assigned_to_user_id (Foreign Key to users, Nullable)
- assigned_by_user_id (Foreign Key to users, Nullable - admin who assigned)
- assigned_at (Timestamp, Nullable)
- created_at (Timestamp)
- updated_at (Timestamp)
- resolved_at (Timestamp, Nullable)
- closed_at (Timestamp, Nullable)
- deleted_at (Timestamp, Nullable - Soft Delete)
```

### 3.2 Feedback Attachments Table
```sql
- id (Primary Key)
- feedback_id (Foreign Key)
- file_name (String)
- file_path (String)
- file_size (Integer)
- file_type (String)
- uploaded_by (Foreign Key to users)
- created_at (Timestamp)
```

### 3.3 Feedback Responses Table
```sql
- id (Primary Key)
- feedback_id (Foreign Key)
- responded_by_user_id (Foreign Key to users - admin/assigned user)
- response_type (Enum: system, email, both)
- message (Text)
- email_subject (String, Nullable - if email response)
- email_recipient (String, Nullable - if email response)
- email_sent (Boolean, Default: false - if email response)
- email_sent_at (Timestamp, Nullable)
- email_failed (Boolean, Default: false)
- email_failure_reason (Text, Nullable)
- is_read_by_user (Boolean, Default: false)
- read_at (Timestamp, Nullable)
- created_at (Timestamp)
- updated_at (Timestamp)
```

### 3.4 Feedback Response Attachments Table
```sql
- id (Primary Key)
- response_id (Foreign Key)
- file_name (String)
- file_path (String)
- file_size (Integer)
- file_type (String)
- created_at (Timestamp)
```

### 3.5 Feedback Assignment History Table
```sql
- id (Primary Key)
- feedback_id (Foreign Key)
- assigned_to_role (String, Nullable)
- assigned_to_user_id (Foreign Key to users, Nullable)
- assigned_by_user_id (Foreign Key to users)
- assignment_notes (Text, Nullable)
- created_at (Timestamp)
```

---

## 4. Email Notifications

### 4.1 Citizen Notifications
- **Feedback Submission Confirmation**:
  - Sent immediately after submission
  - Includes reference number
  - Link to view feedback in system
  
- **Admin Response Notification** (if System Response or Both):
  - Sent when admin/assigned user responds in system
  - Includes response preview
  - Link to view full response
  
- **Assignment Notification** (Optional):
  - Sent when feedback is assigned to a specific user
  - Includes assigned role/user information
  
- **Status Change Notification** (Optional):
  - Sent when status changes to "Resolved" or "Closed"
  - Includes status and any final notes

### 4.2 Admin/Assigned User Notifications
- **New Feedback Assignment**:
  - Sent when feedback is assigned to specific user
  - Includes feedback summary
  - Link to view and respond
  
- **New Unassigned Feedback** (Optional):
  - Sent to all admins if feedback remains unassigned for X hours (configurable)
  - Daily reminder until assigned

---

## 5. Key Questions & Recommendations

### 5.1 Who Should Initially Receive Feedback?

**Recommendation: Super Admin and Admin roles**

**Option A: All Admins See All Feedback (Recommended)**
- All users with "admin" or "super-admin" role can see all unassigned feedback
- Any admin can assign feedback to appropriate role/user
- Simple and flexible

**Option B: Specific Admin Queue**
- One or more designated admins handle initial assignment
- Other admins only see feedback after assignment
- More controlled but requires designation

**Recommendation: Use Option A** - It's simpler and allows any admin to handle assignment based on availability.

### 5.2 Role-Based vs User-Specific Assignment

**Both Options Supported:**
- **Role-Based Assignment**: Assign to "MOI User" role → Any user with that role can see and respond
- **User-Specific Assignment**: Assign to specific user "John Doe (MOI User)" → Only that user sees it

**Recommendation: Support both** - Admins can choose based on the situation.

### 5.3 Response Visibility

**System Response:**
- Visible to citizen in their feedback view
- Creates a conversation thread
- Citizen can see all responses

**Email Response:**
- Email sent to citizen
- Response logged in system (for admin tracking)
- Not visible to citizen in system (they only see email)
- Useful for sensitive matters or when detailed email is needed

**Both:**
- Response visible in system + email sent
- Best of both worlds

---

## 6. User Interface Mockups (Conceptual)

### 6.1 Citizen - Feedback Submission
```
┌─────────────────────────────────────┐
│  Submit Feedback                    │
├─────────────────────────────────────┤
│  Type: [Complaint ▼]                │
│  Subject: [_________________]        │
│  Message:                           │
│  [_____________________________]    │
│  [_____________________________]    │
│  Category: [Optional ▼]             │
│  Attachments: [Choose Files]        │
│  [Submit Feedback]                   │
└─────────────────────────────────────┘
```

### 6.2 Citizen - Feedback List
```
┌─────────────────────────────────────┐
│  My Feedback                        │
├─────────────────────────────────────┤
│  [Filter: All ▼] [Search...]        │
├─────────────────────────────────────┤
│  FB-2024-001234                     │
│  Complaint - Account Issues         │
│  Submitted: 2 days ago              │
│  Status: [Assigned]                 │
│  Assigned to: MOI User              │
│  [View Details]                      │
├─────────────────────────────────────┤
│  FB-2024-001235                     │
│  Suggestion - Service Quality      │
│  Submitted: 1 week ago              │
│  Status: [Resolved]                 │
│  [View Details]                      │
└─────────────────────────────────────┘
```

### 6.3 Admin - Feedback List
```
┌─────────────────────────────────────┐
│  Feedback Management                │
├─────────────────────────────────────┤
│  [Filter: Pending ▼] [Search...]    │
├─────────────────────────────────────┤
│  Ref      Type      Subject    Status    Assigned To    Actions
│  ─────────────────────────────────────────────────────────────
│  FB-001   Complaint Account...  Pending  Unassigned    [View][Assign]
│  FB-002   Inquiry   Payment...  Assigned MOI User      [View][Respond]
│  FB-003   Suggestion Service... Resolved Mayor         [View]
└─────────────────────────────────────┘
```

### 6.4 Admin - Feedback Detail & Assignment
```
┌─────────────────────────────────────┐
│  Feedback #FB-2024-001234           │
│  [Pending] [Assign] [Respond]        │
├─────────────────────────────────────┤
│  Citizen: John Doe                  │
│  Type: Complaint                     │
│  Subject: Account access issue      │
│  Message: [Full message...]         │
├─────────────────────────────────────┤
│  Assign To:                          │
│  Role: [MOI User ▼]                 │
│  User: [Any user with role ▼]       │
│  Notes: [Optional notes...]          │
│  [Assign]                            │
├─────────────────────────────────────┤
│  Responses:                          │
│  [No responses yet]                  │
└─────────────────────────────────────┘
```

---

## 7. Implementation Priority

### Phase 1 (Core Features - Essential)
1. ✅ Feedback submission form (Citizen)
2. ✅ Feedback list view (Citizen)
3. ✅ Feedback detail view (Citizen)
4. ✅ Feedback list view (Admin)
5. ✅ Feedback detail view (Admin)
6. ✅ Assignment functionality (Admin)
7. ✅ Response functionality (Admin - System Response)
8. ✅ Basic status management
9. ✅ Email notifications (submission confirmation)

### Phase 2 (Enhanced Features)
1. Email response functionality
2. File attachments
3. Assignment history
4. Response history
5. Advanced filtering
6. Follow-up comments (Citizen)

### Phase 3 (Optional Enhancements)
1. Bulk assignment
2. Response templates
3. Auto-assignment rules
4. Email templates
5. Notification preferences

---

## 8. Security & Privacy

### 8.1 Data Protection
- **Anonymous Feedback**: Properly anonymize user data if anonymous option selected
- **File Upload Security**: Virus scanning, file type validation, size limits
- **Rate Limiting**: Prevent spam (max 5 submissions per hour per user)
- **Input Validation**: Sanitize all user inputs
- **XSS Protection**: Prevent cross-site scripting attacks
- **CSRF Protection**: All forms must have CSRF tokens

### 8.2 Access Control
- **Role-based Permissions**: 
  - Citizens can only see their own feedback
  - Admins can see all feedback and assign
  - Assigned users can see and respond to assigned feedback
- **Audit Logging**: Log all admin actions (assignment, responses, status changes)
- **Data Retention**: Configurable retention period for old feedback

---

## 9. Success Metrics

### 9.1 Key Performance Indicators
- **Assignment Rate**: % of feedback assigned within 24 hours
- **Response Rate**: % of feedback with response
- **Average Response Time**: Time to first response
- **Resolution Rate**: % of feedback resolved
- **Average Resolution Time**: Time to resolution
- **Feedback Volume**: Number of feedback submissions per period

### 9.2 Goals
- Assign 100% of feedback within 48 hours
- Respond to 90% of feedback within 72 hours after assignment
- Resolve 80% of feedback within 7 days

---

## Conclusion

This simplified feedback system provides:
- **Citizens**: Easy way to submit feedback and track responses
- **Admins**: Simple interface to review and assign feedback
- **Assigned Users**: Ability to respond within system or via email
- **No Complex Dashboards**: Focus on core functionality
- **Role-Based Assignment**: Flexible assignment to roles or specific users

The system is designed to be straightforward, efficient, and focused on the core workflow: Submit → Assign → Respond → Resolve.
