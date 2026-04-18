<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pending Outgoing Goods - Payment Verification') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success/Error Notifications -->
            @if (session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-md animate-slideIn">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-semibold text-green-800">Success!</p>
                            <p class="text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-md animate-slideIn">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-semibold text-red-800">Error!</p>
                            <p class="text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-lg shadow-md animate-slideIn">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-yellow-500 mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                            </path>
                        </svg>
                        <div>
                            <p class="font-semibold text-yellow-800">Warning!</p>
                            <p class="text-yellow-700">{{ session('warning') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('info'))
                <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-lg shadow-md animate-slideIn">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-blue-500 mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-semibold text-blue-800">Info</p>
                            <p class="text-blue-700">{{ session('info') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-3 gap-6 mb-6">
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-yellow-100 rounded-lg">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-yellow-600 font-medium">Pending Orders</p>
                            <p class="text-2xl font-bold text-yellow-800">{{ $pendingOutgoing->total() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-lg">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-blue-600 font-medium">Payment Verified</p>
                            <p class="text-2xl font-bold text-blue-800">
                                {{ $pendingOutgoing->where('payment_status', 'paid')->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-lg">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-red-600 font-medium">Awaiting Payment</p>
                            <p class="text-2xl font-bold text-red-800">
                                {{ $pendingOutgoing->whereIn('payment_status', ['unpaid', 'pending_verification'])->count() }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Orders Table -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Product
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Proof
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pendingOutgoing as $item)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $item->transaction_code }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->customer->name }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ $item->customer->user->email ?? '-' }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">{{ $item->product->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $item->quantity }}
                                                {{ $item->product->unit }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-semibold text-gray-900">Rp
                                                {{ number_format($item->total_price, 0, ',', '.') }}</div>
                                            <div class="text-xs text-gray-500">{{ ucfirst($item->payment_method) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($item->payment_status === 'paid')
                                                <span
                                                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                    ✓ Verified
                                                </span>
                                            @elseif($item->payment_status === 'pending_verification')
                                                <span
                                                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                                    ⏳ Verify
                                                </span>
                                            @elseif($item->payment_status === 'rejected')
                                                <span
                                                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                    ✗ Rejected
                                                </span>
                                            @else
                                                <span
                                                    class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-800">
                                                    ⚠ Unpaid
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if ($item->payment_proof)
                                                <!-- Payment Proof Preview -->
                                                <button type="button"
                                                    onclick="showPaymentProof('{{ asset('storage/' . $item->payment_proof) }}', '{{ $item->transaction_code }}')"
                                                    class="text-blue-600 hover:text-blue-800 font-medium inline-flex items-center">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                                        </path>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                        </path>
                                                    </svg>
                                                    View
                                                </button>
                                            @else
                                                <span class="text-gray-400 text-sm">No proof</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $item->date->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col space-y-1">
                                                <!-- Step 1: Verify Payment (if pending_verification) -->
                                                @if ($item->payment_status === 'pending_verification')
                                                    <button type="button"
                                                        onclick="verifyPayment({{ $item->id }}, '{{ $item->transaction_code }}', {{ $item->total_price }})"
                                                        class="w-full text-left px-3 py-1.5 text-xs font-medium text-white bg-blue-600 hover:bg-blue-700 rounded transition">
                                                        ✓ Verify Payment
                                                    </button>

                                                    <button type="button"
                                                        onclick="rejectPayment({{ $item->id }}, '{{ $item->transaction_code }}')"
                                                        class="w-full text-left px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded transition">
                                                        ✗ Reject Payment
                                                    </button>
                                                @endif

                                                <!-- Step 2: Approve Order (if payment verified) -->
                                                @if ($item->payment_status === 'paid')
                                                    <button type="button"
                                                        onclick="approveOrder({{ $item->id }}, '{{ $item->transaction_code }}', '{{ $item->product->name }}', {{ $item->quantity }}, '{{ $item->product->unit }}')"
                                                        class="w-full text-left px-3 py-1.5 text-xs font-medium text-white bg-green-600 hover:bg-green-700 rounded transition">
                                                        ✓ Approve Order
                                                    </button>

                                                    <button type="button"
                                                        onclick="rejectOrder({{ $item->id }}, '{{ $item->transaction_code }}')"
                                                        class="w-full text-left px-3 py-1.5 text-xs font-medium text-white bg-red-600 hover:bg-red-700 rounded transition">
                                                        ✗ Reject Order
                                                    </button>
                                                @endif

                                                <!-- View Details (always show) -->
                                                <a href="{{ route('outgoing-goods.show', $item->id) }}"
                                                    class="w-full-text-left px-3 py-1.5 text-xs font-medium text-blue-600 hover:text-blue-800 border border-blue-600 hover:bg-blue-50 rounded text-center">
                                                    View Details
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            <p class="mt-4 text-gray-500 text-lg">No pending orders</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($pendingOutgoing->hasPages())
                        <div class="mt-4">
                            {{ $pendingOutgoing->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Proof Modal -->
    <div id="paymentProofModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex-items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b">
                <h3 class="text-lg font-bold text-gray-900">Payment Proof - <span id="modalOrderCode"></span></h3>
                <button onclick="closePaymentProof()" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="p-4 overflow-auto max-h-[calc(90vh-120px)]">
                <img id="paymentProofImage" src="" alt="Payment Proof" class="w-full rounded-lg">
            </div>
            <div class="p-4 border-t bg-gray-50 flex justify-end space-x-2">
                <a id="paymentProofDownload" href="" download
                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium">
                    Download
                </a>
                <button onclick="closePaymentProof()"
                    class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-medium">
                    Close
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            // Auto-hide notifications after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const alerts = document.querySelectorAll('.animate-slideIn');
                    alerts.forEach(alert => {
                        alert.style.transition = 'opacity 0.5s ease-out';
                        alert.style.opacity = '0';
                        setTimeout(() => alert.remove(), 500);
                    });
                }, 5000);
            });

            // Show payment proof modal
            function showPaymentProof(url, orderCode) {
                document.getElementById('paymentProofImage').src = url;
                document.getElementById('paymentProofDownload').href = url;
                document.getElementById('modalOrderCode').textContent = orderCode;
                document.getElementById('paymentProofModal').classList.remove('hidden');
            }

            // Close payment proof modal
            function closePaymentProof() {
                document.getElementById('paymentProofModal').classList.add('hidden');
            }

            // Verify Payment - Enhanced
            function verifyPayment(id, orderCode, totalPrice) {
                Swal.fire({
                    title: 'Verify Payment?',
                    html: `
                <div class="text-left space-y-2 p-4">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <span class="font-semibold">Order Details</span>
                    </div>
                    <p class="text-sm pl-7"><strong>Order Code:</strong> ${orderCode}</p>
                    <p class="text-sm pl-7"><strong>Amount:</strong> <span class="text-green-600 font-semibold">Rp ${new Intl.NumberFormat('id-ID').format(totalPrice)}</span></p>
                    <div class="mt-4 p-3 bg-blue-50 border-l-4 border-blue-500 rounded">
                        <p class="text-sm text-blue-800">
                            💡 After verification, you can approve the order to update stock.
                        </p>
                    </div>
                </div>
            `,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-check-circle"></i> Yes, Verify Payment',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-lg',
                        confirmButton: 'rounded-lg px-4 py-2',
                        cancelButton: 'rounded-lg px-4 py-2'
                    },
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/outgoing-goods/${id}/approve-payment`;

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';

                        form.appendChild(csrfToken);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Approve Order - Enhanced
            function approveOrder(id, orderCode, productName, quantity, unit) {
                Swal.fire({
                    title: 'Approve Order?',
                    html: `
                <div class="text-left space-y-2 p-4">
                    <div class="flex items-center space-x-2 mb-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <span class="font-semibold">Order Information</span>
                    </div>
                    <p class="text-sm pl-7"><strong>Order Code:</strong> ${orderCode}</p>
                    <p class="text-sm pl-7"><strong>Product:</strong> ${productName}</p>
                    <p class="text-sm pl-7"><strong>Quantity:</strong> <span class="text-blue-600 font-semibold">${quantity} ${unit}</span></p>
                    <div class="mt-4 p-3 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                        <p class="text-sm text-yellow-800">
                            <strong>⚠️ Warning:</strong> Stock will be reduced by <span class="font-semibold">${quantity} ${unit}</span>
                        </p>
                    </div>
                </div>
            `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-check-double"></i> Approve & Update Stock',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-lg',
                        confirmButton: 'rounded-lg px-4 py-2',
                        cancelButton: 'rounded-lg px-4 py-2'
                    },
                    showLoaderOnConfirm: true,
                    preConfirm: () => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/outgoing-goods/${id}/approve`;

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';

                        form.appendChild(csrfToken);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Reject Payment - Enhanced
            function rejectPayment(id, orderCode) {
                Swal.fire({
                    title: 'Reject Payment?',
                    html: `
                <div class="text-left mb-4 p-4">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="font-semibold text-red-800">Reject Payment Proof</span>
                    </div>
                    <p class="text-sm pl-7"><strong>Order Code:</strong> ${orderCode}</p>
                    <div class="mt-3 p-3 bg-red-50 border-l-4 border-red-500 rounded">
                        <p class="text-sm text-red-800">
                            ℹ️ Customer will need to re-upload payment proof
                        </p>
                    </div>
                </div>
            `,
                    input: 'textarea',
                    inputLabel: 'Rejection Reason (Required)',
                    inputPlaceholder: 'Example:\n- Payment proof is not clear\n- Wrong transfer amount\n- Invalid bank account\n- Suspicious transaction',
                    inputAttributes: {
                        'aria-label': 'Rejection reason',
                        'class': 'text-sm',
                        'rows': '4'
                    },
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-times-circle"></i> Reject Payment',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-lg',
                        confirmButton: 'rounded-lg px-4 py-2',
                        cancelButton: 'rounded-lg px-4 py-2'
                    },
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Please provide a reason for rejection!';
                        }
                        if (value.length < 10) {
                            return 'Reason must be at least 10 characters long!';
                        }
                    },
                    showLoaderOnConfirm: true,
                    preConfirm: (reason) => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/outgoing-goods/${id}/reject-payment`;

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';

                        const reasonInput = document.createElement('input');
                        reasonInput.type = 'hidden';
                        reasonInput.name = 'reason';
                        reasonInput.value = reason;

                        form.appendChild(csrfToken);
                        form.appendChild(reasonInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Reject Order - Enhanced
            function rejectOrder(id, orderCode) {
                Swal.fire({
                    title: 'Reject Order?',
                    html: `
                <div class="text-left mb-4 p-4">
                    <div class="flex items-center space-x-2 mb-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
                        </svg>
                        <span class="font-semibold text-red-800">Reject Order</span>
                    </div>
                    <p class="text-sm pl-7 mb-3"><strong>Order Code:</strong> ${orderCode}</p>
                    <div class="p-3 bg-red-50 border-l-4 border-red-500 rounded">
                        <p class="text-sm text-red-800">
                            <strong>⚠️ Warning:</strong> This action cannot be undone!
                        </p>
                    </div>
                </div>
            `,
                    input: 'textarea',
                    inputLabel: 'Rejection Reason (Required)',
                    inputPlaceholder: 'Example:\n- Out of stock\n- Product discontinued\n- Duplicate order\n- Customer request cancellation',
                    inputAttributes: {
                        'aria-label': 'Rejection reason',
                        'class': 'text-sm',
                        'rows': '4'
                    },
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fas fa-ban"></i> Reject Order',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true,
                    customClass: {
                        popup: 'rounded-lg',
                        confirmButton: 'rounded-lg px-4 py-2',
                        cancelButton: 'rounded-lg px-4 py-2'
                    },
                    inputValidator: (value) => {
                        if (!value) {
                            return 'Please provide a reason for rejection!';
                        }
                        if (value.length < 10) {
                            return 'Reason must be at least 10 characters long!';
                        }
                    },
                    showLoaderOnConfirm: true,
                    preConfirm: (reason) => {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `/admin/outgoing-goods/${id}/reject`;

                        const csrfToken = document.createElement('input');
                        csrfToken.type = 'hidden';
                        csrfToken.name = '_token';
                        csrfToken.value = '{{ csrf_token() }}';

                        const reasonInput = document.createElement('input');
                        reasonInput.type = 'hidden';
                        reasonInput.name = 'reason';
                        reasonInput.value = reason;

                        form.appendChild(csrfToken);
                        form.appendChild(reasonInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            }

            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closePaymentProof();
                }
            });

            // Close modal on background click
            document.getElementById('paymentProofModal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closePaymentProof();
                }
            });
        </script>

        <style>
            @keyframes slideIn {
                from {
                    transform: translateX(-100%);
                    opacity: 0;
                }

                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }

            .animate-slideIn {
                animation: slideIn 0.3s ease-out;
            }

            /* SweetAlert2 custom styles */
            .swal2-popup {
                font-family: inherit;
            }
        </style>
    @endpush
</x-app-layout>
