@extends('backend.layouts.vertical', ['title' => 'Product List'])

@section('css')
    <style>
        /* Fix modal scrolling and button visibility */
        .modal-dialog-scrollable .modal-body {
            max-height: calc(100vh - 250px);
            overflow-y: auto;
        }

        /* Ensure footer is always visible */
        .modal-footer {
            position: sticky;
            bottom: 0;
            background: white;
            border-top: 1px solid #dee2e6;
            z-index: 1055;
            padding: 1rem;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }

        /* Image preview styling */
        #imagePreview {
            max-width: 100%;
            margin-top: 10px;
        }

        #imagePreview img {
            max-width: 150px;
            max-height: 150px;
            object-fit: contain;
            border-radius: 8px;
            border: 1px solid #ddd;
            padding: 5px;
        }

        /* Product table image */
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .product-row:hover {
            background-color: #f8f9fa;
        }

        @media (min-width: 992px) {
            .modal-dialog-scrollable {
                max-height: 90vh;
            }
        }
        /* SweetAlert2 Custom Button Styles */
        .swal2-popup .btn-primary {
            background-color: #3b7ddd !important;
            border-color: #3b7ddd !important;
            color: #fff !important;
        }

        .swal2-popup .btn-danger {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: #fff !important;
        }

        .swal2-popup .btn {
            padding: 0.375rem 0.75rem;
            border-radius: 0.25rem;
            font-weight: 400;
        }

        .swal2-popup .w-xs {
            min-width: 80px;
        }
    </style>

@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">All Product List</h4>
                        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                            <i class="bx bx-plus me-1"></i>Add Product
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                            <tr>
                                <th>Product Name & Size</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Category</th>
                                <th>Colors</th>
                                <th>Featured</th>
                                <th style="width: 100px;">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($products as $product)
                                <tr class="product-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="position-relative me-3">
                                                @php
                                                    $rawImage = $product->getAttributes()['image'] ?? null;
                                                @endphp
                                                @if($rawImage)
                                                    <img src="{{ asset($rawImage) }}"
                                                         alt="{{ $product->name }}"
                                                         class="product-img"
                                                         onerror="this.src='https://via.placeholder.com/80'">
                                                @else
                                                    <div class="product-img bg-light d-flex align-items-center justify-content-center">
                                                        <i class="bx bx-image text-secondary fs-24"></i>
                                                    </div>
                                                @endif
                                                @if($product->featured)
                                                    <span class="badge bg-warning position-absolute" style="top:5px;right:5px;font-size:10px;">Featured</span>
                                                @endif
                                            </div>
                                            <div>
                                                <h5 class="fs-14 mb-1 text-dark">{{ $product->name }}</h5>
                                                @if($product->sizes)
                                                    <div class="text-muted">
                                                        <small>Size: </small>
                                                        @foreach($product->sizes ?? [] as $size)
                                                            <span class="badge bg-light text-dark border">{{ $size }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <h5 class="fs-14 fw-semibold mb-0 text-primary">
                                            ${{ number_format($product->price, 2) }}
                                        </h5>
                                    </td>
                                    <td>
                                        <p class="mb-0 fw-medium text-dark">{{ $product->stock_quantity }} Item Left</p>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            {{ $product->category->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($product->colors)
                                            <div class="d-flex gap-1">
                                                @foreach($product->colors ?? [] as $color)
                                                    <span style="background-color: {{ $color }}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ddd; display:inline-block;" title="{{ $color }}"></span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox"
                                                   onchange="toggleFeatured({{ $product->id }})"
                                                {{ $product->featured ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-info"
                                                    onclick="window.location.href='{{ route('admin.general.products.detail', $product->id) }}'"
                                                    title="Details">
                                                <i class="bx bx-show"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-warning" onclick="editProduct({{ $product->id }})" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteProduct({{ $product->id }})" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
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

                    <!-- Larkon Style Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-rounded mb-0">
                                {{-- Previous Page Link --}}
                                @if ($products->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">«</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">«</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                    @if ($page == $products->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($products->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">»</a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">»</span>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white" id="productModalLabel">
                        <i class="bx bx-package me-2"></i>Add New Product
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form id="productForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="productId" name="product_id">
                    <input type="hidden" id="method" name="_method" value="POST">

                    <div class="modal-body" style="max-height: 65vh; overflow-y: auto;">
                        <div class="row">
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select id="category_id" name="category_id" class="form-select" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea id="description" name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Price <span class="text-danger">*</span></label>
                                <input type="number" id="price" name="price" class="form-control" step="0.01" required>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Stock Quantity <span class="text-danger">*</span></label>
                                <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" required>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                                <small class="text-muted d-block mt-1">Max 2MB. Will be optimized automatically.</small>
                                <div id="imagePreview" class="mt-2" style="display:none;">
                                    <img id="previewImg" src="" alt="Preview">
                                </div>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Sizes (Comma separated)</label>
                                <input type="text" id="sizes" name="sizes" class="form-control" placeholder="S, M, L, XL">
                                <small class="text-muted">Example: S, M, L, XL</small>
                            </div>
                            <div class="col-lg-6 mb-3">
                                <label class="form-label">Colors (Hex codes, comma separated)</label>
                                <input type="text" id="colors" name="colors" class="form-control" placeholder="#000000, #ffffff">
                                <small class="text-muted">Example: #000000, #ffffff, #ff0000</small>
                            </div>
                            <div class="col-lg-12 mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1">
                                    <label class="form-check-label" for="featured">Mark as featured</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bx bx-save me-1"></i>Save Product
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Product Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Product Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center">
                            <img id="viewImage" src="" class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                        <div class="col-md-8">
                            <h4 id="viewName"></h4>
                            <p id="viewDescription" class="text-muted"></p>
                            <table class="table table-borderless">
                                <tr>
                                    <th>Category:</th>
                                    <td id="viewCategory"></td>
                                </tr>
                                <tr>
                                    <th>Price:</th>
                                    <td id="viewPrice"></td>
                                </tr>
                                <tr>
                                    <th>Stock:</th>
                                    <td id="viewStock"></td>
                                </tr>
                                <tr>
                                    <th>Sizes:</th>
                                    <td id="viewSizes"></td>
                                </tr>
                                <tr>
                                    <th>Colors:</th>
                                    <td id="viewColors"></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Image Preview with Size Validation
        const imageInput = document.getElementById('image');
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Check file size (2MB max)
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            title: 'File Too Large!',
                            text: 'Please select an image smaller than 2MB.',
                            icon: 'warning',
                            customClass: {
                                confirmButton: 'btn btn-primary w-xs mt-2'
                            },
                            buttonsStyling: false,
                            showCloseButton: true
                        });
                        this.value = '';
                        document.getElementById('imagePreview').style.display = 'none';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('previewImg').src = e.target.result;
                        document.getElementById('imagePreview').style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        // Open Create Modal
        function openCreateModal() {
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('method').value = 'POST';
            document.getElementById('productModalLabel').innerHTML = '<i class="bx bx-package me-2"></i>Add New Product';
            document.getElementById('imagePreview').style.display = 'none';
            new bootstrap.Modal(document.getElementById('productModal')).show();
        }

        // View Product
        function viewProduct(id) {
            fetch(`{{ url('admin/general/products') }}/${id}`)
                .then(res => res.json())
                .then(product => {
                    document.getElementById('viewName').textContent = product.name;
                    document.getElementById('viewDescription').textContent = product.description || 'No description';
                    document.getElementById('viewCategory').textContent = product.category?.name || 'N/A';
                    document.getElementById('viewPrice').innerHTML = `<strong class="text-primary">$${parseFloat(product.price).toFixed(2)}</strong>`;
                    document.getElementById('viewStock').textContent = product.stock_quantity + ' items';

                    // Use raw image path
                    if (product.image) {
                        document.getElementById('viewImage').src = `{{ url('/') }}/${product.image}`;
                    } else {
                        document.getElementById('viewImage').src = 'https://via.placeholder.com/300';
                    }

                    const sizes = product.sizes || [];
                    document.getElementById('viewSizes').innerHTML = sizes.map(s => `<span class="badge bg-light text-dark">${s}</span>`).join(' ') || '-';

                    const colors = product.colors || [];
                    document.getElementById('viewColors').innerHTML = colors.map(c => `<span style="display:inline-block;width:20px;height:20px;background:${c};border-radius:50%;border:1px solid #ddd;margin:2px;"></span>`).join('') || '-';

                    new bootstrap.Modal(document.getElementById('viewModal')).show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load product details.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false,
                        showCloseButton: true
                    });
                });
        }

        // Edit Product
        function editProduct(id) {
            fetch(`{{ url('admin/general/products') }}/${id}`)
                .then(res => res.json())
                .then(product => {
                    document.getElementById('productId').value = product.id;
                    document.getElementById('method').value = 'PUT';
                    document.getElementById('name').value = product.name;
                    document.getElementById('category_id').value = product.category_id;
                    document.getElementById('description').value = product.description || '';
                    document.getElementById('price').value = product.price;
                    document.getElementById('stock_quantity').value = product.stock_quantity;
                    document.getElementById('featured').checked = product.featured;

                    document.getElementById('sizes').value = product.sizes ? product.sizes.join(', ') : '';
                    document.getElementById('colors').value = product.colors ? product.colors.join(', ') : '';

                    if (product.image) {
                        document.getElementById('previewImg').src = `{{ url('/') }}/${product.image}`;
                        document.getElementById('imagePreview').style.display = 'block';
                    } else {
                        document.getElementById('imagePreview').style.display = 'none';
                    }

                    document.getElementById('productModalLabel').innerHTML = '<i class="bx bx-edit me-2"></i>Edit Product';
                    new bootstrap.Modal(document.getElementById('productModal')).show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load product for editing.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false,
                        showCloseButton: true
                    });
                });
        }

        // Delete Product with SweetAlert2
        function deleteProduct(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-danger w-xs mt-2'
                },
                buttonsStyling: false,
                showCloseButton: false
            }).then((result) => {
                if (result.value) {
                    fetch(`{{ url('admin/general/products') }}/${id}`, {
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
                        })
                        .catch(error => {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete product.',
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'btn btn-primary w-xs mt-2'
                                },
                                buttonsStyling: false
                            });
                        });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    Swal.fire({
                        title: 'Cancelled',
                        text: 'Your product is safe :)',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                }
            });
        }

        // Toggle Featured
        function toggleFeatured(id) {
            fetch(`{{ url('admin/general/products') }}/${id}/toggle-featured`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(res => res.json())
                .then(data => {
                    console.log('Featured toggled:', data);
                })
                .catch(error => console.error('Error toggling featured:', error));
        }

        // Submit Form with SweetAlert2
        document.getElementById('productForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const productId = document.getElementById('productId').value;
            const method = document.getElementById('method').value;
            const url = productId ? `{{ url('admin/general/products') }}/${productId}` : '{{ route("admin.general.products.store") }}';

            if (method === 'PUT') formData.append('_method', 'PUT');

            const submitBtn = document.getElementById('submitBtn');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';

            fetch(url, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
                .then(res => {
                    if (!res.ok) {
                        return res.json().then(err => Promise.reject(err));
                    }
                    return res.json();
                })
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;

                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
                        Swal.fire({
                            title: 'Success!',
                            text: data.message,
                            icon: 'success',
                            customClass: {
                                confirmButton: 'btn btn-primary w-xs mt-2'
                            },
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => location.reload());
                    }
                })
                .catch(error => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalBtnText;

                    let errorMessage = 'Something went wrong!';
                    if (error.errors) {
                        errorMessage = '<div class="text-start"><ul class="mb-0">';
                        for (const [field, messages] of Object.entries(error.errors)) {
                            messages.forEach(msg => {
                                errorMessage += `<li>${msg}</li>`;
                            });
                        }
                        errorMessage += '</ul></div>';
                    } else if (error.message) {
                        errorMessage = error.message;
                    }

                    Swal.fire({
                        title: 'Validation Error!',
                        html: errorMessage,
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false,
                        showCloseButton: true
                    });
                });
        });
    </script>

@endsection
