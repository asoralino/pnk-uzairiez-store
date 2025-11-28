@extends('backend.layouts.vertical', ['title' => 'Orders Management'])

@section('css')
    <style>
        .card-animate {
            transition: all 0.3s ease;
        }

        .card-animate:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .order-row:hover {
            background-color: #f8f9fa;
        }

        .dropdown-menu {
            min-width: 200px;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
        }
    </style>
@endsection

@section('content')
    <!-- Statistics Widgets - 2 Rows, 4 Columns Each -->
    <div class="row">
        <!-- Row 1 -->
        <!-- Pending Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Pending Orders
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $pendingOrders }}">{{ $pendingOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-warning mb-0">
                                <i class="bx bx-time align-middle"></i> Needs attention
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-warning-subtle text-warning rounded fs-3">
                                <i class="bx bx-time"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Processing Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Processing
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $processingOrders }}">{{ $processingOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-info mb-0">
                                <i class="bx bx-loader align-middle"></i> In progress
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-info-subtle text-info rounded fs-3">
                                <i class="bx bx-loader"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delivered Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Delivered
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $deliveredOrders }}">{{ $deliveredOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-success mb-0">
                                <i class="bx bx-check-circle align-middle"></i> Completed
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-success-subtle text-success rounded fs-3">
                                <i class="bx bx-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipped Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Shipped
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $shippedOrders }}">{{ $shippedOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-primary mb-0">
                                <i class="bx bx-package align-middle"></i> On delivery
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-primary-subtle text-primary rounded fs-3">
                                <i class="bx bx-package"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2 -->
    <div class="row">
        <!-- Total Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Total Orders
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $totalOrders }}">{{ $totalOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-dark mb-0">
                                <i class="bx bx-shopping-bag align-middle"></i> All time
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-secondary-subtle text-secondary rounded fs-3">
                                <i class="bx bx-shopping-bag"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cancelled Orders -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Cancelled
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $cancelledOrders }}">{{ $cancelledOrders }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-danger mb-0">
                                <i class="bx bx-x-circle align-middle"></i> Refunded
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-danger-subtle text-danger rounded fs-3">
                                <i class="bx bx-x-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Total Revenue
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                $<span class="counter-value" data-target="{{ $totalRevenue }}">{{ number_format($totalRevenue, 2) }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-success mb-0">
                                <i class="bx bx-trending-up align-middle"></i> 8.5% vs last month
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-success-subtle text-success rounded fs-3">
                                <i class="bx bx-dollar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-md-6 col-xl-3">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="flex-grow-1">
                            <p class="text-uppercase text-muted fw-medium fs-13 text-truncate mb-3">
                                Total Customers
                            </p>
                            <h4 class="fs-22 fw-semibold mb-3">
                                <span class="counter-value" data-target="{{ $totalCustomers }}">{{ $totalCustomers }}</span>
                            </h4>
                            <p class="mb-0 text-muted">
                            <span class="badge bg-light text-secondary mb-0">
                                <i class="bx bx-group align-middle"></i> Registered users
                            </span>
                            </p>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-secondary-subtle text-secondary rounded fs-3">
                                <i class="bx bx-group"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Orders Alert Widget -->
    @if($recentPendingOrders->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning border-warning">
                        <h5 class="card-title text-white mb-0">
                            <i class="bx bx-error-circle me-1"></i>
                            Recent Pending Orders - Immediate Action Required
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-nowrap mb-0">
                                <thead class="table-light">
                                <tr>
                                    <th>Order #</th>
                                    <th>Customer</th>
                                    <th>Total Amount</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recentPendingOrders as $pending)
                                    <tr>
                                        <td><strong class="text-primary">{{ $pending->order_number }}</strong></td>
                                        <td>{{ $pending->user->name ?? 'Guest' }}</td>
                                        <td><strong>${{ number_format($pending->total_amount, 2) }}</strong></td>
                                        <td><small class="text-muted">{{ $pending->created_at->diffForHumans() }}</small></td>
                                        <td>
                                            <button class="btn btn-sm btn-success"
                                                    onclick="updateOrderStatus({{ $pending->id }}, 'processing')">
                                                <i class="bx bx-check me-1"></i> Process Now
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- All Orders List -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">All Received Orders</h4>
                    <div class="flex-shrink-0">
                        <select class="form-select form-select-sm" onchange="filterOrders(this.value)">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive table-card">
                        <table class="table table-nowrap table-striped-columns mb-0">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">Order ID</th>
                                <th scope="col">Customer</th>
                                <th scope="col">Items</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Status</th>
                                <th scope="col">Created At</th>
                                <th scope="col" style="width: 150px;">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($orders as $order)
                                <tr class="order-row">
                                    <td><strong class="text-primary">{{ $order->order_number }}</strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="flex-grow-1">
                                                <h5 class="fs-14 mb-1">
                                                    <a href="#" class="text-dark">{{ $order->user->name ?? 'Guest' }}</a>
                                                </h5>
                                                @if($order->user)
                                                    <p class="text-muted mb-0 fs-12">{{ $order->user->email }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                    <span class="badge bg-info-subtle text-info">
                                        {{ $order->items_count }} items
                                    </span>
                                    </td>
                                    <td><strong class="text-dark">${{ number_format($order->total_amount, 2) }}</strong></td>
                                    <td>
                                    <span class="badge bg-{{ $order->status_badge }}-subtle text-{{ $order->status_badge }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $order->created_at->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <!-- View Details -->
                                            <a href="{{ route('admin.general.orders.details', $order->id) }}"
                                               class="btn btn-sm btn-info">
                                                <i class="bx bx-show"></i>
                                            </a>

                                            <!-- Status Update Dropdown -->
                                            <div class="btn-group">
                                                <button type="button"
                                                        class="btn btn-sm btn-primary dropdown-toggle"
                                                        data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                    <i class="bx bx-edit"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li><h6 class="dropdown-header">Update Status</h6></li>
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                           onclick="event.preventDefault(); updateOrderStatus({{ $order->id }}, 'pending')">
                                                            <i class="bx bx-time me-2 text-warning"></i>Pending
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                           onclick="event.preventDefault(); updateOrderStatus({{ $order->id }}, 'processing')">
                                                            <i class="bx bx-loader me-2 text-info"></i>Processing
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                           onclick="event.preventDefault(); updateOrderStatus({{ $order->id }}, 'shipped')">
                                                            <i class="bx bx-package me-2 text-primary"></i>Shipped
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="#"
                                                           onclick="event.preventDefault(); updateOrderStatus({{ $order->id }}, 'delivered')">
                                                            <i class="bx bx-check-circle me-2 text-success"></i>Delivered
                                                        </a>
                                                    </li>
                                                    <li><hr class="dropdown-divider"></li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#"
                                                           onclick="event.preventDefault(); updateOrderStatus({{ $order->id }}, 'cancelled')">
                                                            <i class="bx bx-x-circle me-2"></i>Cancel
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>

                                            <!-- Delete -->
                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="deleteOrder({{ $order->id }})"
                                                    title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="py-4">
                                            <i class="bx bx-shopping-bag display-4 text-muted"></i>
                                            <p class="text-muted mt-2">No orders found</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="align-items-center mt-4 pt-2 justify-content-between row text-center text-sm-start">
                        <div class="col-sm">
                            <div class="text-muted">
                                Showing <span class="fw-semibold">{{ $orders->firstItem() ?? 0 }}</span> to
                                <span class="fw-semibold">{{ $orders->lastItem() ?? 0 }}</span> of
                                <span class="fw-semibold">{{ $orders->total() }}</span> Results
                            </div>
                        </div>
                        <div class="col-sm-auto mt-3 mt-sm-0">
                            <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center">
                                {{-- Previous --}}
                                @if ($orders->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">←</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $orders->previousPageUrl() }}" class="page-link">←</a>
                                    </li>
                                @endif

                                {{-- Pages --}}
                                @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                                    @if ($page == $orders->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach

                                {{-- Next --}}
                                @if ($orders->hasMorePages())
                                    <li class="page-item">
                                        <a href="{{ $orders->nextPageUrl() }}" class="page-link">→</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">→</span>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Update Order Status
        function updateOrderStatus(orderId, status) {
            Swal.fire({
                title: 'Update Status?',
                text: `Change order status to ${status}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, update it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-secondary w-xs mt-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.value) {
                    fetch(`{{ url('admin/general/orders') }}/${orderId}/update-status`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ status: status })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: data.message,
                                    icon: 'success',
                                    customClass: {
                                        confirmButton: 'btn btn-primary w-xs mt-2'
                                    },
                                    buttonsStyling: false
                                }).then(() => location.reload());
                            }
                        });
                }
            });
        }

        // Delete Order
        function deleteOrder(orderId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the order!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-danger w-xs me-2 mt-2',
                    cancelButton: 'btn btn-secondary w-xs mt-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.value) {
                    fetch(`{{ url('admin/general/orders') }}/${orderId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: data.message,
                                    icon: 'success',
                                    customClass: {
                                        confirmButton: 'btn btn-primary w-xs mt-2'
                                    },
                                    buttonsStyling: false
                                }).then(() => location.reload());
                            }
                        });
                }
            });
        }

        // Filter Orders
        function filterOrders(status) {
            if (status) {
                window.location.href = `{{ route('admin.general.orders.list') }}?status=${status}`;
            } else {
                window.location.href = `{{ route('admin.general.orders.list') }}`;
            }
        }
    </script>
@endsection
