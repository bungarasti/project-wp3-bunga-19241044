@section('page-title', 'Detail Barang Masuk')

<x-app-layout>
    <div class="flex justify-center items-start min-h-screen py-8">
        <div class="w-full max-w-4xl">
            <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">Barang Masuk</h3>
                <a href="{{ route('incoming-goods.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Back to List
                </a>
            </div>

            <div class="p-6 space-y-6">
                <!-- Transaction Info -->
                <div class="bg-blue-50 p-4 rounded-lg">
                    <div class="flex items-center">
                        <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-gray-600">Transaction Code</p>
                            <p class="text-xl font-bold text-gray-900">{{ $incomingGood->transaction_code }}</p>
                        </div>
                    </div>
                </div>

                <!-- Basic Information -->
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Product</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $incomingGood->product->name }}</p>
                        <p class="text-sm text-gray-500">{{ $incomingGood->product->code }}</p>
                        @if($incomingGood->product->category)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-2">
                            {{ $incomingGood->product->category->name }}
                        </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Supplier</label>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $incomingGood->supplier->name }}</p>
                        <p class="text-sm text-gray-500">{{ $incomingGood->supplier->code }}</p>
                    </div>
                </div>

                <!-- Transaction Details -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-md font-semibold text-gray-800 mb-4">Transaction Details</h4>
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Quantity</label>
                            <p class="mt-1 text-2xl font-bold text-green-600">{{ $incomingGood->quantity }} {{ $incomingGood->product->unit }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Date</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $incomingGood->date->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Price Information -->
                <div class="border-t border-gray-200 pt-6">
                    <h4 class="text-md font-semibold text-gray-800 mb-4">Price Information</h4>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Price per Unit</span>
                            <span class="text-lg font-semibold text-gray-900">Rp {{ number_format($incomingGood->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Quantity</span>
                            <span class="text-lg font-semibold text-gray-900">{{ $incomingGood->quantity }}</span>
                        </div>
                        <div class="border-t border-gray-300 pt-3 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">Total Amount</span>
                            <span class="text-2xl font-bold text-blue-600">Rp {{ number_format($incomingGood->quantity * $incomingGood->price, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                @if($incomingGood->notes)
                <div class="border-t border-gray-200 pt-6">
                    <label class="block text-sm font-medium text-gray-500">Notes</label>
                    <p class="mt-1 text-gray-900">{{ $incomingGood->notes }}</p>
                </div>
                @endif

                <!-- Timestamps -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Created At</label>
                            <p class="mt-1 text-gray-900">{{ $incomingGood->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Last Updated</label>
                            <p class="mt-1 text-gray-900">{{ $incomingGood->updated_at->format('d F Y, H:i') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="border-t border-gray-200 pt-6">
                    <form action="{{ route('incoming-goods.destroy', $incomingGood) }}" method="POST" onsubmit="return confirm('Are you sure? This will decrease the product stock by {{ $incomingGood->quantity }} {{ $incomingGood->product->unit }}.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete Transaction
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>