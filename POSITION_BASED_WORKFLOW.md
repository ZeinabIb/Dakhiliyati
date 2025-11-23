# Position-Based Workflow System

The workflow system now uses **positions** instead of just roles to determine who can handle each workflow step. This makes the system more flexible and clear.

## How It Works

### Positions

Each user in the administration has a `position` field that determines their role in the workflow:

- **`administrative_officer`** - Can claim and review document requests, check criminal records
- **`head_of_division`** - Can approve requests after administrative officer review
- **`secretary`** - Can finalize documents and mark them ready for collection
- **`mukhtar`** - Can validate local documents (if needed)

### Workflow Steps

Each workflow step now has:
- `assigned_to_role` - General role (e.g., 'moi-user')
- `assigned_to_position` - Specific position required (e.g., 'administrative_officer')

### Access Control

Controllers now check **both**:
1. User has the required role (e.g., 'moi-user')
2. User has the required position (e.g., 'administrative_officer')

## Database Structure

### Users Table
- Added `position` column (nullable string)
- Examples: 'administrative_officer', 'head_of_division', 'secretary'

### Workflow Steps Table
- Added `assigned_to_position` column (nullable string)
- Links workflow steps to specific positions

## User Model Methods

```php
// Check if user has a specific position
$user->hasPosition('administrative_officer'); // true/false

// Check if user has any of the given positions
$user->hasAnyPosition(['administrative_officer', 'head_of_division']); // true/false

// Check if user can handle a workflow step
$user->canHandleWorkflowStep('administrative_officer'); // true/false
```

## Test Accounts

After running seeders, you have:

### Administrative Officer
- **Email:** `moiuser1@dakhiliyati.com`
- **Password:** `password123`
- **Position:** `administrative_officer`
- **Can:** Claim requests, check criminal records, approve and forward

### Head of Division
- **Email:** `moiuser2@dakhiliyati.com`
- **Password:** `password123`
- **Position:** `head_of_division`
- **Can:** Review and approve requests forwarded from administrative officers

### Secretary
- **Email:** `secretary@dakhiliyati.com`
- **Password:** `password123`
- **Position:** `secretary`
- **Can:** Finalize documents and mark ready for collection

## Workflow Flow

1. **Document Request Created** → Status: `pending`
2. **Administrative Officer** (with position `administrative_officer`):
   - Sees unclaimed requests
   - Claims a request
   - Checks criminal records
   - Approves and forwards
3. **Head of Division** (with position `head_of_division`):
   - Sees requests forwarded from administrative officers
   - Reviews and approves
   - Forwards to secretary
4. **Secretary** (with position `secretary`):
   - Sees approved requests
   - Finalizes document
   - Marks ready for collection
5. **Citizen** sees document ready

## Benefits

✅ **Clear Separation** - Each position has specific responsibilities
✅ **Flexible** - Easy to add new positions or change assignments
✅ **Secure** - Position-based access control prevents unauthorized access
✅ **Scalable** - Can have multiple users with the same position

## Adding New Positions

1. Add position value to users (via admin panel or seeder)
2. Update workflow steps to use the new position
3. Create controller methods if needed
4. Update views to show position-specific information

## Example: Assigning Position to User

```php
$user = User::find(1);
$user->position = 'administrative_officer';
$user->save();
```

Or via seeder:
```php
User::updateOrCreate(
    ['email' => 'officer@example.com'],
    [
        'name' => 'Administrative Officer',
        'position' => 'administrative_officer',
        // ... other fields
    ]
);
```

## Migration Status

✅ Position column added to `users` table
✅ `assigned_to_position` column added to `workflow_steps` table
✅ User model updated with position methods
✅ WorkflowService updated to use positions
✅ All controllers updated to check positions
✅ Seeders updated to assign positions

## Testing

1. Login as `moiuser1@dakhiliyati.com` (Administrative Officer)
2. You should only see "Administrative Officer" workflow page
3. Login as `moiuser2@dakhiliyati.com` (Head of Division)
4. You should only see "Head of Division" workflow page
5. Login as `secretary@dakhiliyati.com` (Secretary)
6. You should only see "Secretary" workflow page

Each user can only access their position-specific workflow pages!

