@extends('layouts.app')

@section('title', 'My Orders - PNK Uzairiez')

@section('content')
    <div id="orders-app" class="py-8">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Success/Error Messages -->
            <div id="success-message" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 hidden" role="alert">
                <span id="success-text"></span>
            </div>

            <div id="error-message" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 hidden" role="alert">
                <span id="error-text"></span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <aside class="lg:col-span-1">
                    <div class="bg-white border border-gray-200 rounded-lg p-6 sticky top-24">
                        <div class="text-center mb-6">
                            <div class="w-20 h-20 bg-black rounded-full mx-auto mb-4 flex items-center justify-center">
                                <i class="fas fa-user text-2xl text-white"></i>
                            </div>
                            <h3 class="text-xl font-bold">{{ Auth::user()->name }}</h3>
                            <p class="text-gray-600">Fashion Lover</p>
                        </div>

                        <nav class="space-y-2">
                            <a href="{{ route('profile.dashboard') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            <a href="{{ route('profile.orders') }}" class="flex items-center gap-3 p-3 rounded-lg bg-black text-white font-semibold">
                                <i class="fas fa-shopping-bag"></i> Orders
                            </a>
                            <a href="{{ route('profile.address') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </a>
                            <a href="{{ route('profile.account') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-user-cog"></i> Account
                            </a>
                            <a href="{{ route('profile.wishlist') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fas fa-heart"></i> Wishlist
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 hover:text-red-700 w-full text-left">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </nav>
                    </div>
                </aside>

                <!-- Main Content -->
                <main class="lg:col-span-3">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold">My Orders</h1>

                        <!-- Filter Dropdown -->
                        <div class="relative">
                            <label for="status-filter" class="text-sm font-medium text-gray-700 mr-2">Filter:</label>
                            <select id="status-filter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-black focus:border-black cursor-pointer">
                                <option value="">All Orders</option>
                                <option value="pending">Pending</option>
                                <option value="processing">Processing</option>
                                <option value="shipped">Shipped</option>
                                <option value="delivered">Delivered</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                    </div>

                    <!-- Loading State -->
                    <div id="loading" class="text-center py-12 hidden">
                        <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-black"></div>
                        <p class="mt-4 text-gray-600">Loading orders...</p>
                    </div>

                    <!-- Orders Container -->
                    <div id="orders-container"></div>

                    <!-- Pagination Container -->
                    <div id="pagination-container" class="mt-8"></div>
                </main>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const statusFilter = document.getElementById('status-filter');
            const ordersContainer = document.getElementById('orders-container');
            const paginationContainer = document.getElementById('pagination-container');
            const loading = document.getElementById('loading');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            let currentPage = 1;
            let currentStatus = '';

            // Get initial status from URL
            const urlParams = new URLSearchParams(window.location.search);
            const initialStatus = urlParams.get('status');
            if (initialStatus) {
                statusFilter.value = initialStatus;
                currentStatus = initialStatus;
            }

            // Load initial orders
            loadOrders();

            // Filter change handler
            statusFilter.addEventListener('change', function() {
                currentStatus = this.value;
                currentPage = 1;
                loadOrders();

                // Update URL without reload
                const newUrl = currentStatus ? `/profile/orders?status=${currentStatus}` : '/profile/orders';
                window.history.pushState({}, '', newUrl);
            });

            // Load orders function
            function loadOrders() {
                loading.classList.remove('hidden');
                ordersContainer.innerHTML = '';
                paginationContainer.innerHTML = '';

                const params = new URLSearchParams();
                params.append('page', currentPage);
                if (currentStatus) {
                    params.append('status', currentStatus);
                }

                fetch(`/profile/orders?${params.toString()}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        loading.classList.add('hidden');
                        renderOrders(data.orders.data);
                        renderPagination(data.pagination);
                    })
                    .catch(error => {
                        loading.classList.add('hidden');
                        console.error('Error loading orders:', error);
                        showError('Failed to load orders. Please try again.');
                    });
            }

            // Render orders
            function renderOrders(orders) {
                if (orders.length === 0) {
                    ordersContainer.innerHTML = `
                <div class="text-center py-12">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-12">
                        <i class="fas fa-shopping-bag text-6xl text-gray-400 mb-6"></i>
                        <h2 class="text-2xl font-bold text-gray-600 mb-4">No orders found</h2>
                        <p class="text-gray-500 mb-8">
                            ${currentStatus ? `No orders with status "${capitalize(currentStatus)}" found.` : "You haven't placed any orders yet."}
                        </p>
                        <a href="/shop" class="bg-black text-white font-semibold py-3 px-8 rounded-lg hover:bg-gray-800 transition-colors">
                            START SHOPPING
                        </a>
                    </div>
                </div>
            `;
                    return;
                }

                const ordersHtml = orders.map(order => `
            <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow mb-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-xl font-semibold">Order #${order.order_number}</h3>
                        <p class="text-gray-600">Placed on ${formatDate(order.created_at)}</p>
                    </div>
                    <span class="${getStatusClass(order.status)} px-3 py-1 rounded-full text-sm font-semibold">
                        ${capitalize(order.status)}
                    </span>
                </div>

                <div class="border-t border-gray-200 pt-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-600">
                                Total: <span class="font-semibold text-black">$${parseFloat(order.total_amount).toFixed(2)}</span>
                            </p>
                            <p class="text-gray-600 text-sm">${order.order_items_count} item(s)</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="/invoice/${order.id}" class="bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors text-sm no-spa">
                                <i class="fas fa-file-invoice mr-1"></i> View Invoice
                            </a>

                            ${order.status === 'pending' ? `
                                <button onclick="confirmDelete(${order.id})" class="border-2 border-red-500 text-red-600 hover:bg-red-50 hover:text-red-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                                    <i class="fas fa-times-circle mr-1"></i> Cancel & Delete
                                </button>
                            ` : `
                                <button class="cursor-not-allowed border-2 border-gray-300 text-gray-400 bg-gray-100 px-4 py-2 rounded-lg text-sm font-medium" disabled title="Only pending orders can be cancelled">
                                    <i class="fas fa-times-circle mr-1"></i> Cancel & Delete
                                </button>
                            `}
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

                ordersContainer.innerHTML = ordersHtml;
            }

            // Render pagination
            function renderPagination(pagination) {
                if (pagination.last_page <= 1) {
                    paginationContainer.innerHTML = '';
                    return;
                }

                let paginationHtml = '<div class="flex justify-center gap-2">';

                for (let i = 1; i <= pagination.last_page; i++) {
                    const activeClass = i === pagination.current_page ? 'bg-black text-white' : 'bg-gray-200 hover:bg-gray-300';
                    paginationHtml += `
                <button onclick="changePage(${i})" class="${activeClass} px-4 py-2 rounded-lg transition-colors">
                    ${i}
                </button>
            `;
                }

                paginationHtml += '</div>';
                paginationContainer.innerHTML = paginationHtml;
            }

            // Change page function (global)
            window.changePage = function(page) {
                currentPage = page;
                loadOrders();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            // Confirm delete (global)
            window.confirmDelete = function(orderId) {
                Swal.fire({
                    title: 'Cancel & Delete Order?',
                    text: 'Are you sure you want to cancel and permanently delete this order? This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'No, keep it'
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteOrder(orderId);
                    }
                });
            };

            // Delete order
            function deleteOrder(orderId) {
                fetch(`/orders/${orderId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.message) {
                            showSuccess(data.message);
                            Swal.fire({
                                title: 'Deleted!',
                                text: 'Your order has been cancelled and deleted.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            // Reload orders
                            loadOrders();
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        showError('Failed to delete order. Please try again.');
                    });
            }

            // Helper functions
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
            }

            function capitalize(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }

            function getStatusClass(status) {
                const classes = {
                    pending: 'bg-yellow-100 text-yellow-800',
                    processing: 'bg-blue-100 text-blue-800',
                    shipped: 'bg-green-100 text-green-800',
                    delivered: 'bg-green-200 text-green-900',
                    cancelled: 'bg-red-100 text-red-800'
                };
                return classes[status] || 'bg-gray-100 text-gray-800';
            }

            function showSuccess(message) {
                const successEl = document.getElementById('success-message');
                const successText = document.getElementById('success-text');
                successText.textContent = message;
                successEl.classList.remove('hidden');
                setTimeout(() => successEl.classList.add('hidden'), 3000);
            }

            function showError(message) {
                const errorEl = document.getElementById('error-message');
                const errorText = document.getElementById('error-text');
                errorText.textContent = message;
                errorEl.classList.remove('hidden');
                setTimeout(() => errorEl.classList.add('hidden'), 3000);
            }
        });
    </script>
@endpush
