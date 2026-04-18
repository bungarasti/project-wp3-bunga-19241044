<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pending Outgoing Goods - Payment Verification') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">My Orders</h1>
                    <p class="text-gray-600 mt-1">View and manage your orders</p>
                </div>
                <a href="{{ route('customer.outgoing-goods.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-lg transition flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create New Order
                </a>
            </div>

            <!-- Orders Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Order Code</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Product</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Quantity</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Total Price</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Payment</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($outgoingGoods as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->transaction_code }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $item->product->category->name }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ number_format($item->quantity) }}
                                            {{ $item->product->unit }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">Rp
                                            {{ number_format($item->total_price, 0, ',', '.') }}</div>
                                        <div class="text-xs text-gray-500">@ Rp
                                            {{ number_format($item->price, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($item->payment_status === 'paid')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                ✓ Paid
                                            </span>
                                        @elseif($item->payment_status === 'pending_verification')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                                ⏳ Verifying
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
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($item->status === 'approved')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                Approved
                                            </span>
                                        @elseif($item->status === 'rejected')
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                Rejected
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                                Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item->date->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <div class="flex space-x-2">
                                            <!-- View Detail -->
                                            <a href="{{ route('customer.outgoing-goods.show', $item->id) }}"
                                                class="text-blue-600 hover:text-blue-800 font-medium">
                                                View
                                            </a>

                                            <!-- Upload Payment (if unpaid or rejected) -->
                                            @if ($item->payment_status === 'unpaid' || $item->payment_status === 'rejected')
                                                <a href="{{ route('customer.outgoing-goods.upload-payment-form', $item->id) }}"
                                                    class="text-green-600 hover:text-green-800 font-medium">
                                                    Upload Payment
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                            </path>
                                        </svg>
                                        <p class="mt-4 text-gray-500 text-lg">No orders yet</p>
                                        <a href="{{ route('customer.outgoing-goods.create') }}"
                                            class="mt-4 inline-block text-blue-600 hover:text-blue-800 font-medium">
                                            Create your first order →
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($outgoingGoods->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $outgoingGoods->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
