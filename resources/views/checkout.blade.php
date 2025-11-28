@extends('layouts.app')

@section('title', 'Checkout - PNK Uzairiez')

@section('content')
    <div id="checkout-app" class="py-8 bg-gray-50">
        <div class="container mx-auto px-4 max-w-6xl">
            <h1 class="text-4xl font-bold text-center mb-8">CHECKOUT</h1>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($grandTotal < 0.10)
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6 flex items-start">
                    <i class="fas fa-exclamation-triangle text-xl mr-3 mt-1"></i>
                    <div>
                        <strong>Payment Notice:</strong> KHQR (Bakong) payment requires a minimum order of <strong>$0.10 USD</strong>.
                        Your current total is <strong>${{ number_format($grandTotal, 2) }}</strong>.
                    </div>
                </div>
            @endif

            <form id="checkout-form" method="POST" action="{{ route('checkout.process') }}">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Shipping Information -->
                    <div>
                        <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6 shadow-sm">
                            <h2 class="text-2xl font-bold mb-6">Shipping Information</h2>

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Full Name *</label>
                                    <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Email *</label>
                                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Phone *</label>
                                    <input type="tel" name="phone" required value="{{ old('phone', $user->phone ?? '') }}"
                                           placeholder="+855 12 345 678"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-gray-700 font-semibold mb-2">Address *</label>
                                    <textarea name="address" rows="3" required placeholder="Street address, building, apartment"
                                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">{{ old('address', $user->address ?? '') }}</textarea>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">City / Province *</label>
                                        <select name="city" required class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">
                                            <option value="" disabled selected>Select City</option>
                                            @foreach($cities as $city)
                                                <option value="{{ $city }}" {{ (old('city', $user->city ?? '') == $city) ? 'selected' : '' }}>
                                                    {{ $city }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-gray-700 font-semibold mb-2">Postal Code *</label>
                                        <input type="text" name="postal_code" required value="{{ old('postal_code', $user->postal_code ?? '') }}"
                                               placeholder="12000"
                                               class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:border-black focus:outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <h2 class="text-2xl font-bold mb-6">Payment Method</h2>

                            <div class="space-y-3">
                                <!-- KHQR -->
                                <label class="flex items-center p-4 border-2 {{ $grandTotal >= 0.10 ? 'border-black bg-gray-50' : 'opacity-50 cursor-not-allowed border-gray-200' }} rounded-lg cursor-pointer transition-colors payment-option">
                                    <input type="radio" name="payment_method" value="khqr" class="mr-3" {{ $grandTotal >= 0.10 ? 'checked' : 'disabled' }}>
                                    <i class="fas fa-qrcode text-xl mr-3"></i>
                                    <div class="flex-1">
                                        <span class="font-semibold">KHQR (Bakong)</span>
                                        <p class="text-xs text-gray-500">
                                            @if($grandTotal < 0.10)
                                                <span class="text-red-600">⚠️ Minimum $0.10 required</span>
                                            @else
                                                Scan QR code to pay instantly
                                            @endif
                                        </p>
                                    </div>
                                </label>

                                <!-- Stripe -->
                                <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-black transition-colors payment-option">
                                    <input type="radio" name="payment_method" value="stripe" class="mr-3" {{ $grandTotal < 0.10 ? 'checked' : '' }}>
                                    <i class="fas fa-credit-card text-xl mr-3"></i>
                                    <div class="flex-1">
                                        <span class="font-semibold">Credit/Debit Card</span>
                                        <p class="text-xs text-gray-500">Powered by Stripe</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div>
                        <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-24 shadow-sm">
                            <h2 class="text-2xl font-bold mb-6">Order Summary</h2>

                            <div class="space-y-4 mb-6 max-h-96 overflow-y-auto">
                                @foreach($cartItems as $item)
                                    <div class="flex items-center gap-4 py-3 border-b border-gray-200">
                                        @php
                                            // ✅ FIXED: Properly get image from database with multiple fallback options
                                            $imageUrl = null;

                                            // First priority: primaryImage from product_images table
                                            if ($item['product']->primaryImage) {
                                                $imageUrl = $item['product']->primaryImage->full_image_url;
                                            }
                                            // Second priority: first image from images collection
                                            elseif ($item['product']->images && $item['product']->images->isNotEmpty()) {
                                                $imageUrl = $item['product']->images->first()->full_image_url;
                                            }
                                            // Third priority: main image field from products table
                                            elseif ($item['product']->image_url) {
                                                $imageUrl = $item['product']->image_url;
                                            }
                                            // Final fallback: placeholder
                                            else {
                                                $imageUrl = 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=100&h=100&fit=crop';
                                            }
                                        @endphp
                                        <img src="{{ $imageUrl }}"
                                             alt="{{ $item['product']->name }}"
                                             class="w-16 h-16 object-cover rounded-lg"
                                             onerror="this.src='https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=100&h=100&fit=crop'">
                                        <div class="flex-1">
                                            <h4 class="font-semibold line-clamp-1">{{ $item['product']->name }}</h4>
                                            <p class="text-gray-500 text-sm">Qty: {{ $item['quantity'] }} | Size: {{ $item['size'] }}</p>
                                        </div>
                                        <span class="font-bold">${{ number_format($item['subtotal'], 2) }}</span>
                                    </div>
                                @endforeach
                            </div>

                            <div class="space-y-3 mb-6 pb-6 border-b border-gray-200">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Subtotal</span>
                                    <span class="font-semibold">${{ number_format($total, 2) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Shipping</span>
                                    <span class="font-semibold text-green-600">Free</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Tax (1%)</span>
                                    <span class="font-semibold">${{ number_format($tax, 2) }}</span>
                                </div>
                            </div>

                            <div class="flex justify-between text-2xl font-bold mb-6">
                                <span>Total</span>
                                <span>${{ number_format($grandTotal, 2) }}</span>
                            </div>

                            <button type="submit" id="submit-button"
                                    class="w-full bg-black text-white font-bold py-4 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                                <span id="button-text">COMPLETE ORDER</span>
                                <span id="button-loading" style="display: none;">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Processing...
                            </span>
                            </button>

                            <div class="mt-4 text-center text-gray-500 text-sm">
                                <i class="fas fa-shield-alt mr-2"></i>Secure checkout - SSL encrypted
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- KHQR Modal -->
        <div id="khqr-modal" class="fixed inset-0 bg-black bg-opacity-60 z-[9998] flex items-center justify-center p-4" style="display: none;">
            <div class="bg-white rounded-xl w-full max-w-sm shadow-2xl relative">
                <button id="close-modal" class="absolute top-3 right-3 z-10 text-gray-400 hover:text-gray-600 transition">
                    <i class="fas fa-times text-xl"></i>
                </button>

                <div class="bg-blue-600 px-6 py-4 rounded-t-xl">
                    <h2 class="text-xl font-bold text-white text-center">Scan to Pay</h2>
                    <p class="text-xs text-blue-100 text-center mt-1">KHQR Bakong Payment</p>
                </div>

                <div class="p-6">
                    <div class="bg-white p-4 rounded-lg mb-4 border-2 border-gray-200 relative">
                        <div id="qr-container" class="flex items-center justify-center" style="min-height: 240px;"></div>
                        <div id="qr-loading" class="absolute inset-0 flex items-center justify-center bg-white rounded-lg">
                            <i class="fas fa-spinner fa-spin text-3xl text-blue-600"></i>
                        </div>
                    </div>

                    <div class="text-center mb-4 bg-gray-50 border border-gray-200 rounded-lg py-3 px-4">
                        <div class="flex items-center justify-center">
                            <i class="fas fa-store text-blue-600 mr-2"></i>
                            <div>
                                <p class="text-xs text-gray-500">Pay to</p>
                                <p class="font-bold text-base text-gray-800">{{ config('khqr.merchant_name') ?: 'Pnk-Uzairiez-Store' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mb-4 bg-blue-50 border border-blue-200 rounded-lg py-3">
                        <p class="text-xs text-gray-600 mb-1">Amount</p>
                        <p class="text-3xl font-bold text-blue-600">${{ number_format($grandTotal, 2) }}</p>
                    </div>

                    <div id="payment-status" class="mb-4" style="display: none;"></div>

                    <div class="space-y-2 mb-4 text-sm">
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-mobile-alt text-blue-600 w-5 mr-2"></i>
                            <span>Open banking app to scan</span>
                        </div>
                        <div class="flex items-center text-gray-700">
                            <i class="fas fa-clock text-orange-600 w-5 mr-2"></i>
                            <span>Expires in <span id="timer" class="font-bold">3:00</span></span>
                        </div>
                    </div>

                    <div id="checking-status" class="mb-4 text-center">
                        <div class="inline-flex items-center px-4 py-2 bg-gray-100 rounded-full text-sm">
                            <i class="fas fa-spinner fa-spin text-gray-600 mr-2"></i>
                            <span class="text-gray-700">Waiting for payment...</span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button id="cancel-button" class="flex-1 bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition font-medium text-sm">
                            Cancel
                        </button>
                        <button id="refresh-button" class="flex-1 bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition font-medium text-sm">
                            <i class="fas fa-sync-alt mr-1"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        /* ✅ FIXED: SweetAlert z-index above KHQR modal */
        .swal2-container {
            z-index: 9999 !important;
        }

        #qr-container canvas {
            display: none !important;
        }
        #qr-container img {
            display: block !important;
            margin: 0 auto !important;
            max-width: 100% !important;
            height: auto !important;
        }
    </style>

    <script>
        let checkInterval = null;
        let timerInterval = null;
        let khqrData = null;

        function init() {
            if (typeof QRCode === 'undefined' || typeof axios === 'undefined') {
                setTimeout(init, 100);
                return;
            }

            document.querySelectorAll('.payment-option').forEach(opt => {
                opt.addEventListener('click', function() {
                    const radio = this.querySelector('input[type="radio"]');
                    if (!radio.disabled) {
                        radio.checked = true;
                        document.querySelectorAll('.payment-option').forEach(o => {
                            o.classList.remove('border-black', 'bg-gray-50');
                            o.classList.add('border-gray-300');
                        });
                        this.classList.remove('border-gray-300');
                        this.classList.add('border-black', 'bg-gray-50');
                    }
                });
            });

            document.getElementById('checkout-form').addEventListener('submit', async function(e) {
                e.preventDefault();

                const btn = document.getElementById('submit-button');
                const btnText = document.getElementById('button-text');
                const btnLoading = document.getElementById('button-loading');

                btn.disabled = true;
                btnText.style.display = 'none';
                btnLoading.style.display = 'inline';

                const method = document.querySelector('input[name="payment_method"]:checked').value;

                try {
                    const response = await axios.post('{{ route("checkout.process") }}', new FormData(this));

                    if (response.data.success) {
                        if (method === 'stripe' && response.data.redirect_url) {
                            window.location.href = response.data.redirect_url;
                        } else if (method === 'khqr' && response.data.khqr_data) {
                            showModal(response.data.khqr_data);
                            btn.disabled = false;
                            btnText.style.display = 'inline';
                            btnLoading.style.display = 'none';
                        }
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: response.data.error || 'Failed' });
                        btn.disabled = false;
                        btnText.style.display = 'inline';
                        btnLoading.style.display = 'none';
                    }
                } catch (error) {
                    Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.error || 'Failed' });
                    btn.disabled = false;
                    btnText.style.display = 'inline';
                    btnLoading.style.display = 'none';
                }
            });

            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-button').addEventListener('click', closeModal);
            document.getElementById('refresh-button').addEventListener('click', refreshQR);
        }

        function showModal(data) {
            khqrData = data;
            document.getElementById('khqr-modal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            generateQR(data.qr_string);
            startCheck(data.md5, data.order_id);
            startTimer(180);
        }

        function closeModal() {
            Swal.fire({
                title: 'Cancel Payment?',
                text: 'Are you sure you want to cancel this order?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Cancel',
                cancelButtonText: 'No'
            }).then((result) => {
                if (result.isConfirmed) {
                    cancelOrder();
                }
            });
        }

        async function cancelOrder() {
            if (!khqrData || !khqrData.order_id) return;

            try {
                const res = await axios.post('{{ route("checkout.cancel") }}', { order_id: khqrData.order_id });
                if (res.data.success) {
                    document.getElementById('khqr-modal').style.display = 'none';
                    document.body.style.overflow = '';
                    if (checkInterval) clearInterval(checkInterval);
                    if (timerInterval) clearInterval(timerInterval);
                    Swal.fire({ icon: 'success', title: 'Order Cancelled', timer: 2000, showConfirmButton: false });
                    setTimeout(() => { window.location.href = '{{ route("cart") }}'; }, 2000);
                }
            } catch (err) {
                console.error('Cancel error:', err);
                document.getElementById('khqr-modal').style.display = 'none';
                document.body.style.overflow = '';
                if (checkInterval) clearInterval(checkInterval);
                if (timerInterval) clearInterval(timerInterval);
            }
        }

        function generateQR(qrString) {
            const container = document.getElementById('qr-container');
            container.innerHTML = '';

            try {
                new QRCode(container, {
                    text: qrString,
                    width: 240,
                    height: 240,
                    colorDark: "#000000",
                    colorLight: "#ffffff",
                    correctLevel: QRCode.CorrectLevel.H
                });

                setTimeout(() => {
                    document.getElementById('qr-loading').style.display = 'none';
                }, 300);
            } catch (err) {
                console.error('QR error:', err);
                container.innerHTML = '<p class="text-red-600 text-center text-sm">Failed to generate QR</p>';
                document.getElementById('qr-loading').style.display = 'none';
            }
        }

        function startCheck(md5, orderId) {
            checkInterval = setInterval(async () => {
                try {
                    const res = await axios.post('{{ route("checkout.check-khqr-status") }}', { md5 });

                    if (res.data.paid) {
                        clearInterval(checkInterval);
                        clearInterval(timerInterval);
                        showSuccess();
                        setTimeout(() => {
                            window.location.href = res.data.redirect_url || `/invoice/${orderId}`;
                        }, 2000);
                    } else if (res.data.expired) {
                        clearInterval(checkInterval);
                        clearInterval(timerInterval);
                        showExpired();
                    }
                } catch (err) {
                    console.error('Check error:', err);
                }
            }, 3000);
        }

        function startTimer(seconds) {
            let remaining = seconds;
            const timerEl = document.getElementById('timer');

            timerInterval = setInterval(() => {
                if (remaining <= 0) {
                    clearInterval(checkInterval);
                    clearInterval(timerInterval);
                    showExpired();
                    return;
                }

                remaining--;
                const mins = Math.floor(remaining / 60);
                const secs = remaining % 60;
                timerEl.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;

                if (remaining < 60) {
                    timerEl.classList.add('text-red-600', 'font-bold');
                }
            }, 1000);
        }

        function showSuccess() {
            const status = document.getElementById('payment-status');
            status.className = 'bg-green-100 border border-green-400 text-green-700 px-3 py-2 rounded-lg mb-4 flex items-center text-sm';
            status.innerHTML = '<i class="fas fa-check-circle text-lg mr-2"></i><span class="font-semibold">Payment Successful!</span>';
            status.style.display = 'flex';
            document.getElementById('checking-status').style.display = 'none';
        }

        function showExpired() {
            const status = document.getElementById('payment-status');
            status.className = 'bg-yellow-100 border border-yellow-400 text-yellow-800 px-3 py-2 rounded-lg mb-4 text-sm text-center';
            status.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> <span class="font-semibold">QR expired. Click Refresh.</span>';
            status.style.display = 'block';
            document.getElementById('checking-status').style.display = 'none';
        }

        async function refreshQR() {
            const loading = document.getElementById('qr-loading');
            loading.style.display = 'flex';
            document.getElementById('payment-status').style.display = 'none';

            try {
                const res = await axios.post('{{ route("checkout.refresh-khqr") }}', { order_id: khqrData.order_id });
                if (res.data.success && res.data.khqr_data) {
                    if (checkInterval) clearInterval(checkInterval);
                    if (timerInterval) clearInterval(timerInterval);
                    khqrData = res.data.khqr_data;
                    generateQR(khqrData.qr_string);
                    startCheck(khqrData.md5, khqrData.order_id);
                    startTimer(180);
                    document.getElementById('checking-status').style.display = 'block';
                }
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Failed to refresh', timer: 2000, showConfirmButton: false });
                loading.style.display = 'none';
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    </script>
@endsection
