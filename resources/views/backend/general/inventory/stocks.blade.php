@extends('backend.layouts.vertical', ['title' => 'Inventory & Stock Management'])

@section('css')
    <style>
        .stock-row-danger {
            background-color: #ffe5e5 !important;
        }

        .stock-row-danger:hover {
            background-color: #ffd0d0 !important;
        }

        .stock-row-warning {
            background-color: #fff3cd !important;
        }

        .stock-row-warning:hover {
            background-color: #ffe69c !important;
        }

        .widget-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 24px;
        }

        .stat-card {
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .low-stock-alert {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(220, 53, 69, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }
    </style>
@endsection

@section('content')
    <!-- Statistics Widgets Row -->
    <div class="row">
        <!-- Total Products -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Products</h6>
                            <h3 class="mb-0">{{ number_format($totalProducts) }}</h3>
                            <small class="text-muted">Items</small>
                        </div>
                        <div class="widget-icon bg-primary-subtle text-primary">
                            <i class="bx bx-package"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- In Stock -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">In Stock</h6>
                            <h3 class="mb-0 text-success">{{ number_format($inStockProducts) }}</h3>
                            <small class="text-muted">Items</small>
                        </div>
                        <div class="widget-icon bg-success-subtle text-success">
                            <i class="bx bx-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card {{ $lowStockProducts > 0 ? 'low-stock-alert' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Nearly Out of Stock</h6>
                            <h3 class="mb-0 text-warning">{{ number_format($lowStockProducts) }}</h3>
                            <small class="text-muted">Items (≤10)</small>
                        </div>
                        <div class="widget-icon bg-warning-subtle text-warning">
                            <i class="bx bx-error"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Out of Stock -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Out of Stock</h6>
                            <h3 class="mb-0 text-danger">{{ number_format($outOfStockProducts) }}</h3>
                            <small class="text-muted">Items</small>
                        </div>
                        <div class="widget-icon bg-danger-subtle text-danger">
                            <i class="bx bx-x-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Value -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Stock Value</h6>
                            <h3 class="mb-0 text-primary">${{ number_format($totalStockValue, 2) }}</h3>
                            <small class="text-success">
                                <i class="bx bx-trending-up"></i> 4.5% vs last week
                            </small>
                        </div>
                        <div class="widget-icon bg-info-subtle text-info">
                            <i class="bx bx-dollar"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-md-4 col-xl-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-2">Total Customers</h6>
                            <h3 class="mb-0">{{ number_format($totalCustomers) }}</h3>
                            <small class="text-muted">Registered users</small>
                        </div>
                        <div class="widget-icon bg-secondary-subtle text-secondary">
                            <i class="bx bx-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts Widget -->
    @if($lowStockItems->count() > 0)
        <div class="row">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-white">
                        <h5 class="card-title mb-0">
                            <i class="bx bx-error-circle me-2"></i>
                            Low Stock Alerts - Immediate Attention Required
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm mb-0">
                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($lowStockItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->name }}</strong>
                                        </td>
                                        <td>{{ $item->category->name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-danger">{{ $item->stock_quantity }} left</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning">{{ $item->getStockStatusText() }}</span>
                                        </td>
                                        <td>
                                            <!-- FIXED: Pass all 3 parameters -->
                                            <button class="btn btn-sm btn-primary"
                                                    onclick="openStockModal({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->stock_quantity }})">
                                                <i class="bx bx-plus"></i> Add Stock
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


    <!-- Main Stock List -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">All Products - Stock Status</h4>
                        <div>
                            <a href="{{ route('admin.general.products.list') }}" class="btn btn-primary">
                                <i class="bx bx-package me-1"></i>Manage Products
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock Quantity</th>
                                <th>Status</th>
                                <th>Stock Value</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($products as $product)
                                <tr class="{{ $product->isOutOfStock() ? 'stock-row-danger' : ($product->isNearlyOutOfStock() ? 'stock-row-warning' : '') }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $product->image_url }}"
                                                 alt="{{ $product->name }}"
                                                 class="rounded me-2"
                                                 style="width: 40px; height: 40px; object-fit: cover;"
                                                 onerror="this.src='https://via.placeholder.com/40'">
                                            <div>
                                                <strong>{{ $product->name }}</strong>
                                                @if($product->isOutOfStock())
                                                    <br><small class="text-danger">⚠️ OUT OF STOCK</small>
                                                @elseif($product->isNearlyOutOfStock())
                                                    <br><small class="text-warning">⚠️ LOW STOCK ALERT</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $product->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">${{ number_format($product->price, 2) }}</strong>
                                    </td>
                                    <td>
                                        <h5 class="mb-0">
                                            <span class="badge bg-{{ $product->getStockStatusColor() }} fs-6">
                                                {{ $product->stock_quantity }}
                                            </span>
                                        </h5>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $product->getStockStatusColor() }}">
                                            {{ $product->getStockStatusText() }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>${{ number_format($product->price * $product->stock_quantity, 2) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button class="btn btn-sm btn-primary"
                                                    onclick="openStockModal({{ $product->id }}, '{{ $product->name }}', {{ $product->stock_quantity }})"
                                                    title="Update Stock">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            <a href="{{ route('admin.general.products.detail', $product->id) }}"
                                               class="btn btn-sm btn-info"
                                               title="View Details">
                                                <i class="bx bx-show"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bx bx-package fs-48 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-0">No products found.</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-rounded mb-0">
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled"><span class="page-link">«</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $products->previousPageUrl() }}">«</a></li>
                                @endif

                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                @if ($products->hasMorePages())
                                    <li class="page-item"><a class="page-link" href="{{ $products->nextPageUrl() }}">»</a></li>
                                @else
                                    <li class="page-item disabled"><span class="page-link">»</span></li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Stock Modal -->
    <div class="modal fade" id="stockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white">
                        <i class="bx bx-edit me-2"></i>Update Stock
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="stockForm">
                    @csrf
                    <input type="hidden" id="productId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Product</label>
                            <input type="text" id="productName" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Current Stock</label>
                            <input type="text" id="currentStock" class="form-control" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Action</label>
                            <select id="stockAction" name="action" class="form-select" required>
                                <option value="add">Add to existing stock</option>
                                <option value="set">Set new stock quantity</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function openStockModal(productId, productName = '', currentStock = 0) {
            document.getElementById('productId').value = productId;
            document.getElementById('productName').value = productName;
            document.getElementById('currentStock').value = currentStock;
            document.getElementById('quantity').value = '';
            new bootstrap.Modal(document.getElementById('stockModal')).show();
        }

        document.getElementById('stockForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const productId = document.getElementById('productId').value;
            const formData = new FormData(this);

            fetch(`{{ url('admin/general/inventory') }}/${productId}/update-stock`, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('stockModal')).hide();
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
                })
                .catch(error => {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to update stock.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                });
        });
    </script>
@endsection
