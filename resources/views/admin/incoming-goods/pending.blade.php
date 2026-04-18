<x-app-layout>
    @section('page-title', 'Pending Incoming Goods')

    <div class="container mx-auto px-4">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Pending Incoming Goods</h1>
            <p class="text-gray-600 mt-2">Review and approve/reject incoming goods requests from suppliers</p>
        </div>

        <!-- Pending Incoming Goods Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Transaction Code
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Supplier
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Product
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Quantity
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Price
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($pendingIncoming as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $item->transaction_code }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $item->supplier->user->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->supplier->user->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $item->product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item->product->code }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->quantity) }} {{ $item->product->unit }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        Rp {{ number_format($item->price_per_unit, 0, ',', '.') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Total: Rp {{ number_format($item->total_price, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $item->transaction_date ? $item->transaction_date->format('d M Y') : '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <!-- Approve Button -->
                                        <button 
                                            type="button"
                                            onclick="confirmApprove('incoming goods', {{ $item->id }}, '{{ $item->transaction_code }} - {{ $item->product->name }}')"
                                            class="inline-flex items-center px-3 py-1.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md transition duration-150">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            Approve
                                        </button>

                                        <!-- Hidden Approve Form -->
                                        <form id="approve-form-{{ $item->id }}" 
                                              action="{{ route('admin.incoming-goods.approve', $item->id) }}" 
                                              method="POST" 
                                              class="hidden">
                                            @csrf
                                        </form>

                                        <!-- Reject Button -->
                                        <button 
                                            type="button"
                                            onclick="confirmReject('incoming goods', {{ $item->id }}, '{{ $item->transaction_code }} - {{ $item->product->name }}')"
                                            class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-md transition duration-150">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            Reject
                                        </button>

                                        <!-- Hidden Reject Form -->
                                        <form id="reject-form-{{ $item->id }}" 
                                              action="{{ route('admin.incoming-goods.reject', $item->id) }}" 
                                              method="POST" 
                                              class="hidden">
                                            @csrf
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="mt-4 text-lg font-medium text-gray-900">No pending incoming goods</p>
                                    <p class="mt-1 text-sm text-gray-500">All incoming goods requests have been processed</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($pendingIncoming->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $pendingIncoming->links() }}
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('js/approval-notifications.js') }}"></script>
    @endpush
</x-app-layout>