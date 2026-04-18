@section('page-title', 'Product Detail')

<x-app-layout>
    <div class="flex justify-center py-8">
        <div class="w-full max-w-4xl px-4">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800">Product Information</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center px-3 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                            Edit
                        </a>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Product Code</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $product->code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Product Name</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Category</label>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                {{ $product->category ? $product->category->name : 'No Category' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500">Description</label>
                        <p class="mt-1 text-gray-900">{{ $product->description ?? '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Current Stock</label>
                            <p class="mt-1 text-2xl font-bold {{ $product->stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Price</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Unit</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ ucfirst($product->unit) }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created At</label>
                            <p class="mt-1 text-gray-900">{{ $product->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="mt-1 text-gray-900">{{ $product->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>

                    <!-- Transaction History -->
                    <div class="pt-6 border-t border-gray-200">
                        <h4 class="text-md font-semibold text-gray-800 mb-4">Transaction History</h4>
                        
                        <!-- Incoming Goods -->
                        <div class="mb-6">
                            <h5 class="text-sm font-medium text-gray-700 mb-2">Recent Incoming Goods</h5>
                            <div class="bg-gray-50 rounded-lg overflow-hidden">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($product->incomingGoods()->latest()->take(5)->get() as $incoming)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $incoming->date->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $incoming->supplier->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $incoming->quantity }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($incoming->price, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-3 text-sm text-gray-500 text-center">No incoming transactions</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Outgoing Goods -->
                        <div>
                            <h5 class="text-sm font-medium text-gray-700 mb-2">Recent Outgoing Goods</h5>
                            <div class="bg-gray-50 rounded-lg overflow-hidden">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($product->outgoingGoods()->latest()->take(5)->get() as $outgoing)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->date->format('d/m/Y') }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->customer->name }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $outgoing->quantity }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">Rp {{ number_format($outgoing->price, 0, ',', '.') }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-3 text-sm text-gray-500 text-center">No outgoing transactions</td>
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
    </div>
</x-app-layout>