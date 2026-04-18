<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pending Outgoing Goods - Payment Verification') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <a href="{{ route('customer.outgoing-goods.index') }}"
                    class="text-blue-600 hover:text-blue-800 font-medium mb-2 inline-block">
                    ← Back to Orders
                </a>
                <h1 class="text-3xl font-bold text-gray-800">Order Detail</h1>
                <p class="text-gray-600 mt-1">{{ $outgoingGood->transaction_code }}</p>
            </div>

            <div class="grid lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Order Information -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Order Information</h2>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Transaction Code</p>
                                <p class="font-semibold text-gray-900">{{ $outgoingGood->transaction_code }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Order Date</p>
                                <p class="font-semibold text-gray-900">{{ $outgoingGood->date->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Product</p>
                                <p class="font-semibold text-gray-900">{{ $outgoingGood->product->name }}</p>
                                <p class="text-xs text-gray-500">{{ $outgoingGood->product->category->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 mb-1">Quantity</p>
                                <p class="font-semibold text-gray-900">{{ number_format($outgoingGood->quantity) }}
                                    {{ $outgoingGood->product->unit }}</p>
                            </div>
                        </div>

                        @if ($outgoingGood->notes)
                            <div class="mt-4 pt-4 border-t">
                                <p class="text-sm text-gray-500 mb-1">Notes</p>
                                <p class="text-gray-700">{{ $outgoingGood->notes }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Payment Information -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Payment Information</h2>

                        <div class="space-y-3">
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Price per Unit</span>
                                <span class="font-semibold text-gray-900">Rp
                                    {{ number_format($outgoingGood->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between py-2">
                                <span class="text-gray-600">Quantity</span>
                                <span class="font-semibold text-gray-900">{{ number_format($outgoingGood->quantity) }}
                                    {{ $outgoingGood->product->unit }}</span>
                            </div>
                            <div class="border-t border-gray-200 pt-3 flex justify-between">
                                <span class="text-lg font-bold text-gray-900">Total Amount</span>
                                <span class="text-xl font-bold text-blue-600">Rp
                                    {{ number_format($outgoingGood->total_price, 0, ',', '.') }}</span>
                            </div>

                            <div class="border-t border-gray-200 pt-4 space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Payment Method</span>
                                    <span
                                        class="font-semibold text-gray-900">{{ ucfirst($outgoingGood->payment_method) }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Payment Status</span>
                                    @if ($outgoingGood->payment_status === 'paid')
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                            ✓ Paid
                                        </span>
                                    @elseif($outgoingGood->payment_status === 'pending_verification')
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                            ⏳ Pending Verification
                                        </span>
                                    @elseif($outgoingGood->payment_status === 'rejected')
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                            ✗ Payment Rejected
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-800">
                                            ⚠ Unpaid
                                        </span>
                                    @endif
                                </div>
                                @if ($outgoingGood->payment_date)
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Payment Date</span>
                                        <span
                                            class="font-semibold text-gray-900">{{ $outgoingGood->payment_date->format('d M Y') }}</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Payment Rejection Message -->
                            @if ($outgoingGood->payment_status === 'rejected' && $outgoingGood->payment_notes)
                                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                    <p class="text-sm font-semibold text-red-800 mb-1">Payment Rejection Reason:</p>
                                    <p class="text-sm text-red-700">{{ $outgoingGood->payment_notes }}</p>
                                </div>
                            @endif

                            <!-- Upload Payment Button -->
                            @if ($outgoingGood->payment_status === 'unpaid' || $outgoingGood->payment_status === 'rejected')
                                <div class="mt-6">
                                    <a href="{{ route('customer.outgoing-goods.upload-payment-form', $outgoingGood->id) }}"
                                        class="block w-full bg-green-600 hover:bg-green-700 text-white text-center font-semibold py-3 rounded-lg transition">
                                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12">
                                            </path>
                                        </svg>
                                        {{ $outgoingGood->payment_status === 'rejected' ? 'Re-upload Payment Proof' : 'Upload Payment Proof' }}
                                    </a>
                                </div>
                            @endif

                            <!-- Bank Transfer Info -->
                            @if (
                                ($outgoingGood->payment_status === 'unpaid' || $outgoingGood->payment_status === 'rejected') &&
                                    $outgoingGood->payment_method === 'transfer')
                                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                    <p class="font-semibold text-blue-900 mb-2">Bank Transfer Details:</p>
                                    <div class="text-sm space-y-1">
                                        <p><span class="text-blue-700">Bank:</span> <strong>BCA</strong></p>
                                        <p><span class="text-blue-700">Account Number:</span>
                                            <strong>1234567890</strong></p>
                                        <p><span class="text-blue-700">Account Name:</span> <strong>PT Inventory
                                                System</strong>
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Payment Proof (if uploaded) -->
                    @if ($outgoingGood->payment_proof)
                        <div class="bg-white rounded-lg shadow-lg p-6">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">Payment Proof</h2>

                            @php
                                $isPdf = Str::endsWith($outgoingGood->payment_proof, '.pdf');
                            @endphp

                            @if ($isPdf)
                                <a href="{{ asset('storage/' . $outgoingGood->payment_proof) }}" target="_blank"
                                    class="flex items-center justify-center p-8 border-2 border-dashed border-gray-300 rounded-lg hover:border-blue-500 transition group">
                                    <svg class="w-16 h-16 text-gray-400 group-hover:text-blue-500 mr-4" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-gray-900 group-hover:text-blue-600">View PDF</p>
                                        <p class="text-sm text-gray-500">Click to open payment proof</p>
                                    </div>
                                </a>
                            @else
                                <a href="{{ asset('storage/' . $outgoingGood->payment_proof) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $outgoingGood->payment_proof) }}"
                                        alt="Payment Proof"
                                        class="w-full max-w-2xl mx-auto rounded-lg border-2 border-gray-200 shadow-md hover:shadow-xl transition cursor-pointer">
                                </a>
                                <p class="text-sm text-gray-500 text-center mt-3">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7">
                                        </path>
                                    </svg>
                                    Click image to view full size
                                </p>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Order Status Card -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Order Status</h2>

                        @if ($outgoingGood->status === 'approved')
                            <div class="p-4 bg-green-50 border border-green-200 rounded-lg">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-green-900">Order Approved</p>
                                        <p class="text-sm text-green-700 mt-1">Your order has been approved and
                                            processed</p>
                                    </div>
                                </div>
                            </div>
                        @elseif($outgoingGood->status === 'rejected')
                            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-red-900">Order Rejected</p>
                                        <p class="text-sm text-red-700 mt-1">Your order has been rejected</p>

                                        @if ($outgoingGood->rejection_reason)
                                            <div class="mt-3 pt-3 border-t border-red-200">
                                                <p class="text-sm font-semibold text-red-800">Reason:</p>
                                                <p class="text-sm text-red-700 mt-1">
                                                    {{ $outgoingGood->rejection_reason }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="font-semibold text-blue-900">Pending Approval</p>
                                        <p class="text-sm text-blue-700 mt-1">Waiting for admin to review your order
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Timeline -->
                    <div class="bg-white rounded-lg shadow-lg p-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Timeline</h2>

                        <div class="space-y-4">
                            <!-- Step 1: Created -->
                            <div class="flex">
                                <div
                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="font-semibold text-gray-900">Order Created</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $outgoingGood->created_at->format('d M Y, H:i') }}</p>
                                </div>
                            </div>

                            <!-- Step 2: Payment Uploaded -->
                            @if ($outgoingGood->payment_proof)
                                <div class="flex">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 rounded-full bg-green-500 flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-semibold text-gray-900">Payment Proof Uploaded</p>
                                        <p class="text-sm text-gray-500">
                                            {{ $outgoingGood->payment_date ? $outgoingGood->payment_date->format('d M Y') : '-' }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <div class="flex">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">2</span>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-semibold text-gray-500">Upload Payment Proof</p>
                                        <p class="text-sm text-gray-400">Pending</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Step 3: Approved/Rejected -->
                            @if ($outgoingGood->approved_at)
                                <div class="flex">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 rounded-full {{ $outgoingGood->status === 'approved' ? 'bg-green-500' : 'bg-red-500' }} flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-semibold text-gray-900">Order
                                            {{ ucfirst($outgoingGood->status) }}</p>
                                        <p class="text-sm text-gray-500">
                                            {{ $outgoingGood->approved_at->format('d M Y, H:i') }}</p>
                                    </div>
                                </div>
                            @else
                                <div class="flex">
                                    <div
                                        class="flex-shrink-0 w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">3</span>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-semibold text-gray-500">Admin Approval</p>
                                        <p class="text-sm text-gray-400">Pending</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
