@extends('backend.layouts.vertical', ['title' => 'Order Details'])

@section('css')
    <style>
        .order-tracking {
            position: relative;
        }

        .order-tracking-step {
            position: relative;
            padding: 20px 0;
        }

        .order-tracking-step:before {
            content: '';
            position: absolute;
            left: 20px;
            top: 50px;
            bottom: -30px;
            width: 2px;
            background: #e9ecef;
        }

        .order-tracking-step:last-child:before {
            display: none;
        }

        .tracking-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
            background: white;
            border: 2px solid #e9ecef;
        }

        .tracking-icon.active {
            background: #0ab39c;
            border-color: #0ab39c;
            color: white;
        }

        .tracking-icon.completed {
            background: #0ab39c;
            border-color: #0ab39c;
            color: white;
        }

        /* Print Invoice Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            #invoiceContent, #invoiceContent * {
                visibility: visible;
            }
            #invoiceContent {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
@endsection

@section('content')
    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Order Details</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.general.orders.list') }}">Orders</a></li>
                        <li class="breadcrumb-item active">Order Details</li>
                        <li class="breadcrumb-item active">{{ $order->order_number }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Info Header -->
    <div class="row">
        <div class="col-xl-9">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title flex-grow-1 mb-0">
                            Order {{ $order->order_number }}
                        </h5>
                        <div class="flex-shrink-0">
                            <a href="{{ route('admin.general.orders.list') }}" class="btn btn-secondary btn-sm">
                                <i class="bx bx-arrow-back me-1"></i>Back to Orders
                            </a>
                            <button class="btn btn-primary btn-sm" onclick="openInvoiceModal()">
                                <i class="bx bx-printer me-1"></i>Print Invoice
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-2 text-uppercase fw-medium fs-13">Order Date</p>
                            <h5 class="fs-14 mb-0">
                                {{ $order->created_at->format('M d, Y') }}
                                <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                            </h5>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-2 text-uppercase fw-medium fs-13">Order Status</p>
                            <span class="badge bg-{{ $order->status_badge }}-subtle text-{{ $order->status_badge }} fs-12">
                            {{ ucfirst($order->status) }}
                        </span>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-2 text-uppercase fw-medium fs-13">Total Amount</p>
                            <h5 class="fs-14 mb-0 text-primary">${{ number_format($order->total_amount, 2) }}</h5>
                        </div>
                        <div class="col-6 col-md-3">
                            <p class="text-muted mb-2 text-uppercase fw-medium fs-13">Payment Method</p>
                            <h5 class="fs-14 mb-0">
                                <i class="bx {{ $order->payment_method_icon }} me-1"></i>
                                {{ $order->payment_method_name }}
                            </h5>
                        </div>
                    </div>

                    <!-- Order Timeline -->
                    <div class="mt-4">
                        <h5 class="mb-3">Order Timeline</h5>
                        <div class="order-tracking">
                            <div class="order-tracking-step d-flex">
                                <div class="tracking-icon completed">
                                    <i class="bx bx-check"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">Order Placed</h6>
                                    <p class="text-muted mb-0 fs-13">{{ $order->created_at->format('M d, Y, h:i A') }}</p>
                                </div>
                            </div>

                            <div class="order-tracking-step d-flex">
                                <div class="tracking-icon {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'completed' : ($order->status == 'pending' ? 'active' : '') }}">
                                    <i class="bx {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bx-check' : 'bx-loader' }}"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">Processing</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        @if(in_array($order->status, ['processing', 'shipped', 'delivered']))
                                            {{ $order->updated_at->format('M d, Y, h:i A') }}
                                        @else
                                            Pending
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="order-tracking-step d-flex">
                                <div class="tracking-icon {{ in_array($order->status, ['shipped', 'delivered']) ? 'completed' : ($order->status == 'processing' ? 'active' : '') }}">
                                    <i class="bx {{ in_array($order->status, ['shipped', 'delivered']) ? 'bx-check' : 'bx-package' }}"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">Shipped</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        @if(in_array($order->status, ['shipped', 'delivered']))
                                            {{ $order->updated_at->format('M d, Y, h:i A') }}
                                        @else
                                            Pending
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="order-tracking-step d-flex">
                                <div class="tracking-icon {{ $order->status == 'delivered' ? 'completed' : ($order->status == 'shipped' ? 'active' : '') }}">
                                    <i class="bx {{ $order->status == 'delivered' ? 'bx-check' : 'bx-home' }}"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">Delivered</h6>
                                    <p class="text-muted mb-0 fs-13">
                                        @if($order->status == 'delivered')
                                            {{ $order->updated_at->format('M d, Y, h:i A') }}
                                        @else
                                            Pending
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Order Items</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-centered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Amount</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php $subtotal = 0; @endphp
                            @foreach($order->items as $item)
                                @php $itemTotal = $item->price * $item->quantity; $subtotal += $itemTotal; @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ $item->product->image_url }}"
                                                     alt="{{ $item->product->name ?? 'Product' }}"
                                                     class="avatar-sm rounded me-3"
                                                     onerror="this.src='https://via.placeholder.com/50'">
                                            @endif
                                            <div>
                                                <h5 class="fs-14 mb-1">
                                                    {{ $item->product->name ?? 'Product Deleted' }}
                                                </h5>
                                                @if($item->product && $item->product->sizes)
                                                    <p class="text-muted mb-0 fs-12">
                                                        Size: {{ is_array($item->product->sizes) ? implode(', ', $item->product->sizes) : $item->product->sizes }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="fw-medium">${{ number_format($itemTotal, 2) }}</td>
                                </tr>
                            @endforeach

                            <!-- Totals -->
                            <tr class="border-top border-top-dashed">
                                <td colspan="3"></td>
                                <td colspan="2" class="fw-medium p-0">
                                    <table class="table table-borderless mb-0">
                                        <tbody>
                                        <tr>
                                            <td>Subtotal:</td>
                                            <td class="text-end">${{ number_format($subtotal, 2) }}</td>
                                        </tr>
                                        @if($order->coupon)
                                            <tr>
                                                <td>
                                                    Discount
                                                    <span class="badge bg-success-subtle text-success">
                                                        {{ $order->coupon->code }}
                                                    </span>
                                                </td>
                                                <td class="text-end text-success">
                                                    -${{ number_format($order->coupon->discount_amount ?? 0, 2) }}
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td>Shipping:</td>
                                            <td class="text-end">$0.00</td>
                                        </tr>
                                        <tr>
                                            <td>Tax:</td>
                                            <td class="text-end">$0.00</td>
                                        </tr>
                                        <tr class="border-top border-top-dashed">
                                            <th scope="row">Total:</th>
                                            <th class="text-end text-primary">
                                                ${{ number_format($order->total_amount, 2) }}
                                            </th>
                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-xl-3">
            <!-- Customer Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-user align-middle me-1"></i>Customer Details
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->user)
                        <div class="text-center mb-3">
                            <div class="avatar-lg mx-auto mb-3">
                                <div class="avatar-title bg-primary-subtle text-primary rounded-circle fs-36">
                                    {{ strtoupper(substr($order->user->name, 0, 1)) }}
                                </div>
                            </div>
                            <h5 class="fs-16 mb-1">{{ $order->user->name }}</h5>
                            <p class="text-muted mb-0">{{ $order->user->email }}</p>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                <tr>
                                    <td class="fw-medium">Email:</td>
                                    <td class="text-end">
                                        <a href="mailto:{{ $order->user->email }}">{{ $order->user->email }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Phone:</td>
                                    <td class="text-end">{{ $order->user->phone ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">Orders:</td>
                                    <td class="text-end">
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $order->user->orders->count() }}
                                    </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="bx bx-user-x display-4 text-muted"></i>
                            <p class="text-muted mt-2">Guest Customer</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-map align-middle me-1"></i>Shipping Address
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->shipping_address)
                        <p class="mb-1 fw-medium">{{ $order->shipping_address['name'] ?? ($order->user ? $order->user->name : 'N/A') }}</p>
                        <p class="text-muted mb-1">{{ $order->shipping_address['address'] ?? 'N/A' }}</p>
                        <p class="text-muted mb-1">{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}</p>
                        <p class="text-muted mb-1">{{ $order->shipping_address['country'] ?? '' }}</p>
                        @if(isset($order->shipping_address['phone']))
                            <p class="text-muted mb-0">
                                <i class="bx bx-phone me-1"></i>{{ $order->shipping_address['phone'] }}
                            </p>
                        @endif
                    @else
                        <p class="text-muted mb-0">No shipping address provided</p>
                    @endif
                </div>
            </div>

            <!-- Billing Address -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-receipt align-middle me-1"></i>Billing Address
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->billing_address)
                        <p class="mb-1 fw-medium">{{ $order->billing_address['name'] ?? ($order->user ? $order->user->name : 'N/A') }}</p>
                        <p class="text-muted mb-1">{{ $order->billing_address['address'] ?? 'N/A' }}</p>
                        <p class="text-muted mb-1">{{ $order->billing_address['city'] ?? '' }}, {{ $order->billing_address['state'] ?? '' }} {{ $order->billing_address['zip'] ?? '' }}</p>
                        <p class="text-muted mb-0">{{ $order->billing_address['country'] ?? '' }}</p>
                    @else
                        <p class="text-muted mb-0">Same as shipping address</p>
                    @endif
                </div>
            </div>

            <!-- Payment Info -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-credit-card align-middle me-1"></i>Payment Info
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bx {{ $order->payment_method_icon }} fs-24 text-primary me-2"></i>
                        <div>
                            <p class="mb-0 fw-medium">{{ $order->payment_method_name }}</p>
                            @if($order->card_last4)
                                <p class="text-muted mb-0 fs-12">xxxx xxxx xxxx {{ $order->card_last4 }}</p>
                            @endif
                        </div>
                    </div>
                    @if($order->transaction_id)
                        <p class="text-muted mb-2">
                            <strong>Transaction ID:</strong><br>
                            <code>{{ $order->transaction_id }}</code>
                        </p>
                    @endif
                    <span class="badge bg-{{ $order->payment_status_badge }}-subtle text-{{ $order->payment_status_badge }}">
                    <i class="bx bx-check-circle align-middle"></i> {{ ucfirst($order->payment_status) }}
                </span>
                </div>
            </div>

            <!-- Update Status -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="bx bx-edit align-middle me-1"></i>Update Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-warning btn-sm" onclick="updateOrderStatus({{ $order->id }}, 'pending')">
                            <i class="bx bx-time me-1"></i>Set Pending
                        </button>
                        <button class="btn btn-info btn-sm" onclick="updateOrderStatus({{ $order->id }}, 'processing')">
                            <i class="bx bx-loader me-1"></i>Set Processing
                        </button>
                        <button class="btn btn-primary btn-sm" onclick="updateOrderStatus({{ $order->id }}, 'shipped')">
                            <i class="bx bx-package me-1"></i>Set Shipped
                        </button>
                        <button class="btn btn-success btn-sm" onclick="updateOrderStatus({{ $order->id }}, 'delivered')">
                            <i class="bx bx-check-circle me-1"></i>Set Delivered
                        </button>
                        <button class="btn btn-danger btn-sm" onclick="updateOrderStatus({{ $order->id }}, 'cancelled')">
                            <i class="bx bx-x-circle me-1"></i>Cancel Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Print Modal -->
    <div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header no-print">
                    <h5 class="modal-title">Invoice - {{ $order->order_number }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="invoiceContent">
                    <!-- Invoice content will be loaded here -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer no-print">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="printInvoice()">
                        <i class="bx bx-printer me-1"></i>Print
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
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

        function openInvoiceModal() {
            const modal = new bootstrap.Modal(document.getElementById('invoiceModal'));
            modal.show();

            // Load invoice content
            fetch(`{{ route('admin.general.orders.invoice', $order->id) }}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('invoiceContent').innerHTML = generateInvoiceHTML(data.order);
                    }
                });
        }

        function generateInvoiceHTML(order) {
            let itemsHTML = '';
            let subtotal = 0;

            order.items.forEach(item => {
                const total = item.price * item.quantity;
                subtotal += total;
                itemsHTML += `
                <tr>
                    <td>
                        <strong>${item.product ? item.product.name : 'Product Deleted'}</strong>
                        ${item.product && item.product.sizes ? `<br><small class="text-muted">Size: ${item.product.sizes}</small>` : ''}
                    </td>
                    <td class="text-center">${item.quantity}</td>
                    <td class="text-end">$${parseFloat(item.price).toFixed(2)}</td>
                    <td class="text-end">$0.00</td>
                    <td class="text-end fw-medium">$${total.toFixed(2)}</td>
                </tr>
            `;
            });

            const discount = order.coupon ? parseFloat(order.coupon.discount_amount || 0) : 0;
            const tax = 0;

            return `
            <div class="card border-0">
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-6">
                            <h2 class="mb-3">${order.order_number}</h2>
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm">
                                    <tr>
                                        <td class="fw-medium">Invoice:</td>
                                        <td>${order.order_number}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Issue Date:</td>
                                        <td>${new Date(order.created_at).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Due Date:</td>
                                        <td>${new Date(new Date(order.created_at).setDate(new Date(order.created_at).getDate() + 3)).toLocaleDateString('en-US', {year: 'numeric', month: 'long', day: 'numeric'})}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Amount:</td>
                                        <td>$${parseFloat(order.total_amount).toFixed(2)}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-medium">Status:</td>
                                        <td><span class="badge bg-success">Paid</span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-6 text-end">
                            <h3 class="text-primary mb-3">${order.user ? order.user.name : 'PNK Store'}</h3>
                            ${order.billing_address ? `
                                <p class="mb-1">${order.billing_address.address || ''}</p>
                                <p class="mb-1">${order.billing_address.city || ''}, ${order.billing_address.state || ''} ${order.billing_address.zip || ''}</p>
                                <p class="mb-1">Phone: ${order.billing_address.phone || 'N/A'}</p>
                                <p class="mb-1">Email: ${order.user ? order.user.email : 'N/A'}</p>
                            ` : ''}
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="mb-3">Bill To:</h5>
                            ${order.shipping_address ? `
                                <p class="mb-1"><strong>${order.shipping_address.name || (order.user ? order.user.name : 'N/A')}</strong></p>
                                <p class="mb-1">${order.shipping_address.address || 'N/A'}</p>
                                <p class="mb-1">${order.shipping_address.city || ''}, ${order.shipping_address.state || ''} ${order.shipping_address.zip || ''}, ${order.shipping_address.country || ''}</p>
                                <p class="mb-1">Phone: ${order.shipping_address.phone || 'N/A'}</p>
                                <p class="mb-1">Email: ${order.user ? order.user.email : 'N/A'}</p>
                            ` : '<p class="text-muted">No shipping address</p>'}
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Product Name</th>
                                    <th class="text-center" style="width: 100px;">Quantity</th>
                                    <th class="text-end" style="width: 120px;">Price</th>
                                    <th class="text-end" style="width: 100px;">Tax</th>
                                    <th class="text-end" style="width: 120px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${itemsHTML}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-medium">Sub Total:</td>
                                    <td class="text-end fw-medium">$${subtotal.toFixed(2)}</td>
                                </tr>
                                ${discount > 0 ? `
                                <tr>
                                    <td colspan="4" class="text-end fw-medium">Discount ${order.coupon ? `(${order.coupon.code})` : ''}:</td>
                                    <td class="text-end fw-medium text-success">-$${discount.toFixed(2)}</td>
                                </tr>
                                ` : ''}
                                <tr>
                                    <td colspan="4" class="text-end fw-medium">Estimated Tax (0%):</td>
                                    <td class="text-end fw-medium">$${tax.toFixed(2)}</td>
                                </tr>
                                <tr class="table-active">
                                    <td colspan="4" class="text-end fw-bold fs-5">Grand Amount:</td>
                                    <td class="text-end fw-bold fs-5 text-primary">$${parseFloat(order.total_amount).toFixed(2)}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="text-center">
                        <p class="text-muted mb-0">Thank you for your business!</p>
                        <p class="text-muted">If you have any questions, please contact us at ShinoTempest@pnkstore.com</p>
                    </div>
                </div>
            </div>
        `;
        }

        function printInvoice() {
            window.print();
        }
    </script>
@endsection
