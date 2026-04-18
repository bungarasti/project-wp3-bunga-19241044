/**
 * Approval Notifications Script
 * Handles approve/reject confirmations with SweetAlert2
 */

// Approve Confirmation
function confirmApprove(type, id, name) {
    Swal.fire({
        title: 'Approve Confirmation',
        html: `Are you sure you want to <strong class="text-green-600">approve</strong> this ${type}?<br><br><strong>${name}</strong>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Approve!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        showLoaderOnConfirm: true,
        preConfirm: () => {
            // Submit the form
            document.getElementById(`approve-form-${id}`).submit();
        }
    });
}

// Reject Confirmation
function confirmReject(type, id, name) {
    Swal.fire({
        title: 'Reject Confirmation',
        html: `Are you sure you want to <strong class="text-red-600">reject</strong> this ${type}?<br><br><strong>${name}</strong>`,
        icon: 'warning',
        input: 'textarea',
        inputLabel: 'Rejection Reason (Optional)',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, Reject!',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
        showLoaderOnConfirm: true,
        preConfirm: (reason) => {
            // Add reason to form if provided
            if (reason) {
                const form = document.getElementById(`reject-form-${id}`);
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'reason';
                input.value = reason;
                form.appendChild(input);
            }
            // Submit the form
            document.getElementById(`reject-form-${id}`).submit();
        }
    });
}

// Delete Confirmation (bonus)
function confirmDelete(itemName) {
    Swal.fire({
        title: 'Are you sure?',
        html: `You are about to delete:<br><strong>${itemName}</strong><br><br>This action cannot be undone!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // If confirmed, submit the nearest form
            event.target.closest('form').submit();
        }
    });
}