<x-app-layout>
    @section('page-title', 'Upload Payment Proof')

    <div class="container mx-auto px-4">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Upload Payment Proof</h1>
            <p class="text-gray-600 mt-2">Order #{{ $outgoingGood->transaction_code }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- Order Summary -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h2>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Product:</span>
                        <span class="font-semibold text-gray-800">{{ $outgoingGood->product->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Quantity:</span>
                        <span class="font-semibold text-gray-800">{{ $outgoingGood->quantity }}
                            {{ $outgoingGood->product->unit }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Price per Unit:</span>
                        <span class="font-semibold text-gray-800">Rp
                            {{ number_format($outgoingGood->price_per_unit, 0, ',', '.') }}</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 mt-3"></div>
                    <div class="flex justify-between text-lg">
                        <span class="text-gray-800 font-bold">Total Amount:</span>
                        <span class="font-bold text-blue-600">Rp
                            {{ number_format($outgoingGood->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h3 class="font-semibold text-gray-800 mb-2">Payment Method:</h3>
                    <p class="text-gray-700">{{ ucfirst($outgoingGood->payment_method) }}</p>

                    @if ($outgoingGood->payment_method === 'transfer')
                        <div class="mt-4 p-3 bg-white rounded border border-blue-300">
                            <p class="text-sm text-gray-600 mb-2"><strong>Bank Account Details:</strong></p>
                            <p class="text-sm">Bank: <strong>BCA</strong></p>
                            <p class="text-sm">Account Number: <strong>1234567890</strong></p>
                            <p class="text-sm">Account Name: <strong>PT Inventory System</strong></p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Upload Form -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Upload Payment Proof</h2>

                <form method="POST" action="{{ route('customer.outgoing-goods.upload-payment', $outgoingGood->id) }}"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Payment Proof Upload -->
                    <div class="mb-6">
                        <label for="payment_proof" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Proof (Image/PDF) *
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition cursor-pointer"
                            onclick="document.getElementById('payment_proof').click()">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                </path>
                            </svg>
                            <p class="mt-2 text-sm text-gray-600">
                                <span class="font-semibold text-blue-600">Click to upload</span> or drag and drop
                            </p>
                            <p class="text-xs text-gray-500">PNG, JPG, JPEG, PDF up to 5MB</p>
                        </div>
                        <input type="file" name="payment_proof" id="payment_proof"
                            accept="image/png,image/jpg,image/jpeg,application/pdf" required class="hidden"
                            onchange="displayFileName()">
                        <p id="file-name" class="mt-2 text-sm text-gray-600"></p>
                        @error('payment_proof')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Date -->
                    <div class="mb-6">
                        <label for="payment_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Date *
                        </label>
                        <input type="date" name="payment_date" id="payment_date" required value="{{ date('Y-m-d') }}"
                            max="{{ date('Y-m-d') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Payment Notes -->
                    <div class="mb-6">
                        <label for="payment_notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Payment Notes (Optional)
                        </label>
                        <textarea name="payment_notes" id="payment_notes" rows="3"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Add any notes about the payment"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex space-x-4">
                        <button type="submit"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition">
                            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Upload Payment Proof
                        </button>
                        <a href="{{ route('customer.outgoing-goods.index') }}"
                            class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-6 rounded-lg text-center transition">
                            Cancel
                        </a>
                    </div>
                </form>

                <!-- Info -->
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 mr-3" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm text-yellow-800">
                                <strong>Note:</strong> After uploading payment proof, admin will verify your payment and
                                approve your order.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function displayFileName() {
                const input = document.getElementById('payment_proof');
                const fileName = document.getElementById('file-name');

                if (input.files && input.files[0]) {
                    fileName.textContent = '✓ Selected: ' + input.files[0].name;
                    fileName.classList.add('text-green-600', 'font-semibold');
                }
            }
        </script>
    @endpush
</x-app-layout>
