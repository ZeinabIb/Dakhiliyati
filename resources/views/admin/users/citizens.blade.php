@extends('admin.layout')

@section('title', 'Citizens')
@section('subtitle', 'Manage registered citizens')

@section('content')
<style>
    .delete-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.2s ease;
    }
    
    .delete-modal.active {
        display: flex;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    
    .delete-modal-content {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        animation: slideUp 0.3s ease;
        position: relative;
    }
    
    .delete-modal-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    .delete-modal-icon svg {
        width: 40px;
        height: 40px;
        color: #ef4444;
    }
    
    .delete-modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
        text-align: center;
        margin-bottom: 0.75rem;
    }
    
    .delete-modal-message {
        font-size: 0.9375rem;
        color: #64748b;
        text-align: center;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }
    
    .delete-modal-info {
        background: #f8fafc;
        border-radius: 8px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .delete-modal-info-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #475569;
        margin-bottom: 0.5rem;
    }
    
    .delete-modal-info-item:last-child {
        margin-bottom: 0;
    }
    
    .delete-modal-info-item svg {
        width: 16px;
        height: 16px;
        color: #94a3b8;
        flex-shrink: 0;
    }
    
    .delete-modal-actions {
        display: flex;
        gap: 0.75rem;
    }
    
    .delete-modal-actions button {
        flex: 1;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
    }
    
    .delete-modal-cancel {
        background: #f1f5f9;
        color: #475569;
    }
    
    .delete-modal-cancel:hover {
        background: #e2e8f0;
    }
    
    .delete-modal-confirm {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }
    
    .delete-modal-confirm:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }
    
    .success-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        z-index: 2000;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        animation: slideInRight 0.3s ease;
        max-width: 400px;
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .success-toast-icon {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
    }
    
    .success-toast-message {
        font-weight: 600;
        font-size: 0.9375rem;
    }
</style>

@if(session('success'))
    <div class="success-toast" id="successToast">
        <svg class="success-toast-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span class="success-toast-message">{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(function() {
            const toast = document.getElementById('successToast');
            if (toast) {
                toast.style.animation = 'slideInRight 0.3s ease reverse';
                setTimeout(() => toast.remove(), 300);
            }
        }, 3000);
    </script>
@endif

<!-- Delete Confirmation Modal -->
<div class="delete-modal" id="deleteModal">
    <div class="delete-modal-content">
        <div class="delete-modal-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        </div>
        <h3 class="delete-modal-title">Delete Citizen?</h3>
        <p class="delete-modal-message">Are you sure you want to delete this citizen? This action cannot be undone.</p>
        <div class="delete-modal-info" id="deleteModalInfo">
            <!-- Info will be populated by JavaScript -->
        </div>
        <form id="deleteForm" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
        </form>
        <div class="delete-modal-actions">
            <button type="button" class="delete-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <button type="button" class="delete-modal-confirm" onclick="confirmDelete()">Yes, Delete</button>
        </div>
    </div>
</div>

@if($citizens->count() > 0)
    <div class="card">
        <div class="card-title">Citizens List</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>ID Number</th>
                        <th>Date of Birth</th>
                        <th>Governorate</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($citizens as $citizen)
                        <tr>
                            <td><strong style="color: #6366f1;">#{{ $citizen->id }}</strong></td>
                            <td><strong>{{ $citizen->name ?? 'N/A' }}</strong></td>
                            <td>{{ $citizen->surname ?? 'N/A' }}</td>
                            <td>
                                <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                    {{ $citizen->id_number ?? 'N/A' }}
                                </span>
                            </td>
                            <td>{{ $citizen->date_of_birth ? $citizen->date_of_birth->format('M d, Y') : 'N/A' }}</td>
                            <td>{{ $citizen->governorate ?? 'N/A' }}</td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $citizen->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.users.citizens.show', $citizen) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                                    <a href="{{ route('admin.users.citizens.show', $citizen) }}?edit=1" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Edit</a>
                                    <button type="button" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.75rem;" onclick="openDeleteModal({{ $citizen->id }}, {{ json_encode(($citizen->name ?? 'N/A') . ' ' . ($citizen->surname ?? '')) }}, {{ json_encode($citizen->id_number ?? 'N/A') }}, {{ json_encode(route('admin.users.citizens.destroy', $citizen)) }})">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0; margin-top: 1rem;">
            {{ $citizens->links() }}
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <svg style="width: 40px; height: 40px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">No citizens found</h3>
        <p style="color: #64748b; margin-bottom: 2rem;">Start by uploading ID cards using the ID Reader tool.</p>
        <a href="{{ route('admin.id-reader') }}" class="btn btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Go to ID Reader
        </a>
    </div>
@endif

<script>
let deleteFormAction = '';

function openDeleteModal(id, name, idNumber, action) {
    deleteFormAction = action;
    const modal = document.getElementById('deleteModal');
    const infoDiv = document.getElementById('deleteModalInfo');
    
    infoDiv.innerHTML = `
        <div class="delete-modal-info-item">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            <span><strong>Name:</strong> ${name}</span>
        </div>
        <div class="delete-modal-info-item">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
            </svg>
            <span><strong>ID Number:</strong> ${idNumber}</span>
        </div>
        <div class="delete-modal-info-item">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
            </svg>
            <span><strong>Citizen ID:</strong> #${id}</span>
        </div>
    `;
    
    modal.classList.add('active');
}

function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.remove('active');
    deleteFormAction = '';
}

function confirmDelete() {
    if (deleteFormAction) {
        const form = document.getElementById('deleteForm');
        form.action = deleteFormAction;
        form.submit();
    }
}

// Close modal when clicking outside
document.getElementById('deleteModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});
</script>
@endsection
