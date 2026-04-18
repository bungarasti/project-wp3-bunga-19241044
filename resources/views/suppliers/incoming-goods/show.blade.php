<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Incoming Goods Detail') }}
            </h2>
            <a href="{{ route('supplier.incoming-goods.index') }}"
                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    
                    <!-- Status Badge -->
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900">{{ $incomingGood->transaction_code }}</h3>
                        </div>
                        <div>
                            @if($incomingGood->status === 'pending')
                                <span class="px-4 py-2 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    Pending Approval
                                </span>
                            @elseif($incomingGood->status === 'approved')
                                <span class="px-4 py-2 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                    Approved
                                </span>
                            @else
                                <span class="px-4 py-2 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                    Rejected
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Transaction Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Transaction Information</h4>
                            
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Product</p>
                                    <p class="text-base font-medium text-gray-900">{{ $incomingGood->product->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $incomingGood->product->code }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-gray-500">Quantity</p>
                                    <p class="text-base font-medium text-gray-900">{{ $incomingGood->quantity }} {{ $incomingGood->product->unit }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-gray-500">Price per Unit</p>
                                    <p class="text-base font-medium text-gray-900">Rp {{ number_format($incomingGood->price, 0, ',', '.') }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-gray-500">Total Amount</p>
                                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($incomingGood->total, 0, ',', '.') }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-gray-500">Transaction Date</p>
                                    <p class="text-base font-medium text-gray-900">{{ $incomingGood->date->format('d F Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-500 uppercase mb-3">Status Information</h4>
                            
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Submitted By</p>
                                    <p class="text-base font-medium text-gray-900">{{ $incomingGood->creator->name ?? 'N/A' }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm text-gray-500">Submitted At</p>
                                    <p class="text-base font-medium text-gray-900">{{ $incomingGood->created_at->format('d F Y, H:i') }}</p>
                                </div>
                                
                                @if($incomingGood->status === 'approved')
                                    <div>
                                        <p class="text-sm text-gray-500">Approved By</p>
                                        <p class="text-base font-medium text-gray-900">{{ $incomingGood->approver->name ?? 'N/A' }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500">Approved At</p>
                                        <p class="text-base font-medium text-gray-900">{{ $incomingGood->approved_at?->format('d F Y, H:i') ?? 'N/A' }}</p>
                                    </div>
                                @endif
                                
                                @if($incomingGood->status === 'rejected')
                                    <div>
                                        <p class="text-sm text-gray-500">Rejected By</p>
                                        <p class="text-base font-medium text-gray-900">{{ $incomingGood->approver->name ?? 'N/A' }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm text-gray-500">Rejection Reason</p>
                                        <p class="text-base font-medium text-red-700">{{ $incomingGood->rejection_reason ?? 'N/A' }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if($incomingGood->notes)
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h4 class="text-sm font-semibold text-gray-500 uppercase mb-2">Notes</h4>
                            <p class="text-base text-gray-700">{{ $incomingGood->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>