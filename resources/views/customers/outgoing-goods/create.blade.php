<x-app-layout>
    @section('page-title', 'Create Order')

    <div class="container mx-auto px-4">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Create New Order</h1>
            <p class="text-gray-600 mt-2">Select products and submit your order</p>
        </div>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg">
                <p class="font-semibold mb-2">Please fix the following errors:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('customer.outgoing-goods.store') }}" id="orderForm">
                @csrf

                <!-- Product Selection -->
                <div class="mb-6">
                    <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Select Product *
                    </label>
                    <select name="product_id" id="product_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        onchange="updatePrice()">
                        <option value="">-- Choose Product --</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}" data-unit="{{ $product->unit }}">
                                {{ $product->name }} - Rp {{ number_format($product->price, 0, ',', '.') }}
                                (Stock: {{ $product->stock }} {{ $product->unit }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Quantity -->
                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Quantity *
                    </label>
                    <input type="number" name="quantity" id="quantity" min="1" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Enter quantity" oninput="calculateTotal()">
                    <p class="text-sm text-gray-500 mt-1">Available stock: <span id="available-stock">-</span></p>
                    @error('quantity')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price Summary (Auto Calculate) -->
                <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Price Summary</h3>

                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Price per Unit:</span>
                            <span class="font-semibold text-gray-800">Rp <span id="display-price">0</span></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Quantity:</span>
                            <span class="font-semibold text-gray-800"><span id="display-qty">0</span> <span
                                    id="display-unit">pcs</span></span>
                        </div>
                        <div class="border-t border-blue-300 pt-2 mt-2"></div>
                        <div class="flex justify-between text-lg">
                            <span class="text-gray-800 font-bold">Total Price:</span>
                            <span class="font-bold text-blue-600">Rp <span id="display-total">0</span></span>
                        </div>
                    </div>
                </div>

                <!-- Hidden inputs for price -->
                <input type="hidden" name="price_per_unit" id="price_per_unit" value="0">
                <input type="hidden" name="total_price" id="total_price" value="0">

                <!-- Payment Method -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Payment Method *
                    </label>
                    <div class="grid grid-cols-3 gap-4">
                        <!-- Bank Transfer -->
                        <label class="relative flex cursor-pointer">
                            <input type="radio" name="payment_method" value="transfer" checked required
                                class="peer sr-only">
                            <div
                                class="w-full p-4 border-2 border-gray-300 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:border-blue-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-600 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                        </path>
                                    </svg>
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-900">Bank Transfer</div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Cash -->
                        <label class="relative flex cursor-pointer">
                            <input type="radio" name="payment_method" value="cash" required class="peer sr-only">
                            <div
                                class="w-full p-4 border-2 border-gray-300 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:border-blue-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-600 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-900">Cash</div>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Credit -->
                        <label class="relative flex cursor-pointer">
                            <input type="radio" name="payment_method" value="credit" required
                                class="peer sr-only">
                            <div
                                class="w-full p-4 border-2 border-gray-300 rounded-lg peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:border-blue-400">
                                <div class="flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-600 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    <div class="text-center">
                                        <div class="font-semibold text-gray-900">Credit</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Transaction Date -->
                <div class="mb-6">
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                        Transaction Date *
                    </label>
                    <input type="date" name="date" id="date" required value="{{ date('Y-m-d') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>

                <!-- Notes (Optional) -->
                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        Notes (Optional)
                    </label>
                    <textarea name="notes" id="notes" rows="3"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                        placeholder="Additional notes for this order"></textarea>
                </div>

                <!-- Info Message -->
                <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-yellow-800">
                                <strong>Important:</strong> After submitting this order, you need to upload payment
                                proof before admin can process your order.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                        Submit Order
                    </button>
                    <a href="{{ route('customer.outgoing-goods.index') }}"
                        class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg text-center transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            let currentPrice = 0;
            let currentStock = 0;
            let currentUnit = '';

            function updatePrice() {
                const select = document.getElementById('product_id');
                const selectedOption = select.options[select.selectedIndex];

                if (selectedOption.value) {
                    currentPrice = parseFloat(selectedOption.dataset.price);
                    currentStock = parseInt(selectedOption.dataset.stock);
                    currentUnit = selectedOption.dataset.unit;

                    document.getElementById('display-price').textContent = formatNumber(currentPrice);
                    document.getElementById('available-stock').textContent = currentStock + ' ' + currentUnit;
                    document.getElementById('display-unit').textContent = currentUnit;
                    document.getElementById('price_per_unit').value = currentPrice;

                    // Set max quantity
                    document.getElementById('quantity').max = currentStock;

                    calculateTotal();
                } else {
                    resetCalculation();
                }
            }

            function calculateTotal() {
                const quantity = parseInt(document.getElementById('quantity').value) || 0;

                if (quantity > currentStock) {
                    alert('Quantity exceeds available stock!');
                    document.getElementById('quantity').value = currentStock;
                    return;
                }

                const total = currentPrice * quantity;

                document.getElementById('display-qty').textContent = quantity;
                document.getElementById('display-total').textContent = formatNumber(total);
                document.getElementById('total_price').value = total;
            }

            function resetCalculation() {
                document.getElementById('display-price').textContent = '0';
                document.getElementById('display-qty').textContent = '0';
                document.getElementById('display-total').textContent = '0';
                document.getElementById('available-stock').textContent = '-';
                document.getElementById('display-unit').textContent = 'pcs';
                document.getElementById('quantity').value = '';
                currentPrice = 0;
                currentStock = 0;
            }

            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
        </script>
    @endpush
</x-app-layout>
