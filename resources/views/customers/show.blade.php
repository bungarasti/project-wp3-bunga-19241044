@section('page-title', 'Customer Detail')

<x-app-layout>
    <div class="flex justify-center py-8">
        <div class="w-full max-w-4xl px-4">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Customer Information</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="{{ route('customers.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Customer Code</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $customer->code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Customer Name</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $customer->name }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Address</label>
                        <p class="mt-1 text-gray-900">{{ $customer->address ?? '-' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-gray-900">{{ $customer->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-gray-900">{{ $customer->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created At</label>
                            <p class="mt-1 text-gray-900">{{ $customer->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="mt-1 text-gray-900">{{ $customer->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Transaction Statistics -->
                    <div class="pt-6 border-t border-gray-200">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Transaction Statistics</h4>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600">Total Transactions</p>
                                <p class="text-2xl font-bold text-blue-600">{{ $customer->outgoingGoods->count() }}</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600">Total Items Purchased</p>
                                <p class="text-2xl font-bold text-red-600">{{ $customer->outgoingGoods->sum('quantity') }}</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-600">Total Value</p>
                                <p class="text-2xl font-bold text-purple-600">Rp {{ number_format($customer->outgoingGoods->sum(function($item) { return $item->quantity * $item->price; }), 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction History -->
                    <div class="pt-6 border-t border-gray-200">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Recent Outgoing Goods</h4>
                        <div class="bg-gray-50 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse($customer->outgoingGoods()->latest()->take(10)->get() as $outgoing)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->date->format('d/m/Y') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->product->name }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->quantity }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($outgoing->price, 0, ',', '.') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($outgoing->quantity * $outgoing->price, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-3 text-sm text-gray-500 text-center">No transactions yet</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>