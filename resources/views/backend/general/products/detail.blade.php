@extends('backend.layouts.vertical', ['title' => 'Product Details'])

@section('css')
    <style>
        .product-main-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .product-thumbnail {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .product-thumbnail:hover {
            border-color: #3b7ddd;
            transform: scale(1.05);
        }

        .product-thumbnail.active {
            border-color: #3b7ddd;
        }

        .image-upload-zone {
            border: 2px dashed #ccc;
            border-radius: 12px;
            padding: 40px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .image-upload-zone:hover {
            border-color: #3b7ddd;
            background-color: #f8f9fa;
        }

        /* Image Item Container */
        .image-item {
            position: relative;
            display: inline-block;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .image-item .product-thumbnail {
            display: block;
        }

        /* Action Buttons - Always visible with smooth transition */
        .image-actions {
            position: absolute;
            top: 5px;
            right: 5px;
            display: flex;
            gap: 5px;
            z-index: 10;
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: auto;
        }

        /* Show buttons on hover */
        .image-item:hover .image-actions {
            opacity: 1;
        }

        /* Keep buttons visible when hovering over them */
        .image-actions:hover {
            opacity: 1;
        }

        /* Button styling */
        .image-actions .btn {
            padding: 4px 8px;
            font-size: 12px;
            line-height: 1;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
            border: none;
        }

        .image-actions .btn:hover {
            transform: scale(1.1);
        }

        /* Primary badge positioning */
        .badge-primary-image {
            position: absolute;
            top: 5px;
            left: 5px;
            z-index: 10;
            font-size: 10px;
            padding: 4px 8px;
        }

        /* Thumbnail gallery */
        .thumbnail-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .product-main-image {
                height: 300px;
            }

            .product-thumbnail {
                width: 80px;
                height: 80px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <a href="{{ route('admin.general.products.list') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back me-1"></i> Back to List
                    </a>
                </div>
                <h4 class="page-title">Product Details</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Product Images Section -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Product Images</h5>

                    <!-- Main Image Display -->
                    <div class="mb-3">
                        @php
                            $mainImage = $product->primaryImage ? $product->primaryImage->full_image_url : $product->image_url;
                        @endphp
                        <img id="mainProductImage"
                             src="{{ $mainImage }}"
                             alt="{{ $product->name }}"
                             class="product-main-image"
                             onerror="this.src='https://via.placeholder.com/500'">
                    </div>

                    <!-- Thumbnail Gallery -->
                    <div class="thumbnail-gallery">
                        @forelse($product->images as $image)
                            <div class="image-item">
                                @if($image->is_primary)
                                    <span class="badge bg-success badge-primary-image">Primary</span>
                                @endif

                                <!-- Action Buttons -->
                                <div class="image-actions">
                                    @if(!$image->is_primary)
                                        <button class="btn btn-sm btn-primary"
                                                onclick="setPrimary({{ $image->id }})"
                                                title="Set as Primary">
                                            <i class="bx bx-star"></i>
                                        </button>
                                    @endif
                                    <button class="btn btn-sm btn-danger"
                                            onclick="deleteImage({{ $image->id }})"
                                            title="Delete">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </div>

                                <!-- Thumbnail Image -->
                                <img src="{{ $image->full_image_url }}"
                                     alt="Product Image"
                                     class="product-thumbnail {{ $image->is_primary ? 'active' : '' }}"
                                     onclick="changeMainImage('{{ $image->full_image_url }}', this)"
                                     onerror="this.src='https://via.placeholder.com/100'">
                            </div>
                        @empty
                            <p class="text-muted">No additional images uploaded.</p>
                        @endforelse
                    </div>

                    <!-- Upload Additional Images -->
                    <div class="mt-4">
                        <h6 class="mb-3">Upload Additional Images</h6>
                        <form id="uploadImagesForm" enctype="multipart/form-data">
                            @csrf
                            <div class="image-upload-zone" onclick="document.getElementById('imageFiles').click()">
                                <i class="bx bx-cloud-upload fs-1 text-muted"></i>
                                <p class="mb-0 mt-2">Click to upload additional images</p>
                                <small class="text-muted">Max 10 images, 2MB each</small>
                            </div>
                            <input type="file"
                                   id="imageFiles"
                                   name="images[]"
                                   multiple
                                   accept="image/*"
                                   class="d-none"
                                   onchange="uploadImages()">
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Information Section -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="mb-2">{{ $product->name }}</h3>
                            @if($product->featured)
                                <span class="badge bg-warning text-dark">
                                <i class="bx bx-star me-1"></i>Featured Product
                            </span>
                            @endif
                        </div>
                        <a href="{{ route('admin.general.products.list') }}"
                           class="btn btn-primary"
                           onclick="event.preventDefault(); window.location.href='{{ route('admin.general.products.list') }}?edit={{ $product->id }}'">
                            <i class="bx bx-edit me-1"></i> Edit Product
                        </a>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h4 class="text-primary mb-0">${{ number_format($product->price, 2) }}</h4>
                        </div>
                        <div class="col-md-6 text-end">
                        <span class="badge {{ $product->stock_quantity > 10 ? 'bg-success' : ($product->stock_quantity > 0 ? 'bg-warning' : 'bg-danger') }} fs-6">
                            {{ $product->stock_quantity }} In Stock
                        </span>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mb-2">Description</h5>
                    <p class="text-muted">{{ $product->description ?: 'No description available.' }}</p>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h6 class="mb-2">Category</h6>
                            <span class="badge bg-secondary fs-6">{{ $product->category->name ?? 'N/A' }}</span>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2">SKU</h6>
                            <p class="mb-0 fw-semibold">#{{ str_pad($product->id, 6, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    </div>

                    <hr>

                    @if($product->sizes)
                        <div class="mb-3">
                            <h6 class="mb-2">Available Sizes</h6>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach($product->sizes as $size)
                                    <span class="badge bg-light text-dark border fs-6 px-3 py-2">{{ $size }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($product->colors)
                        <div class="mb-3">
                            <h6 class="mb-2">Available Colors</h6>
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach($product->colors as $color)
                                    <div style="background-color: {{ $color }};
                                            width: 35px;
                                            height: 35px;
                                            border-radius: 50%;
                                            border: 2px solid #ddd;
                                            cursor: pointer;
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);"
                                         title="{{ $color }}"
                                         data-bs-toggle="tooltip"></div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-2">Created At</h6>
                            <p class="mb-0 text-muted">
                                <i class="bx bx-calendar me-1"></i>
                                {{ $product->created_at->format('M d, Y H:i') }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-2">Last Updated</h6>
                            <p class="mb-0 text-muted">
                                <i class="bx bx-time me-1"></i>
                                {{ $product->updated_at->format('M d, Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Change main image on thumbnail click
        function changeMainImage(imageUrl, element) {
            document.getElementById('mainProductImage').src = imageUrl;
            document.querySelectorAll('.product-thumbnail').forEach(img => img.classList.remove('active'));
            element.classList.add('active');
        }

        // Upload multiple images
        function uploadImages() {
            const form = document.getElementById('uploadImagesForm');
            const formData = new FormData(form);
            const fileInput = document.getElementById('imageFiles');

            // Validate file count
            if (fileInput.files.length > 10) {
                Swal.fire({
                    title: 'Too Many Files!',
                    text: 'You can upload maximum 10 images at once.',
                    icon: 'warning',
                    customClass: {
                        confirmButton: 'btn btn-primary w-xs mt-2'
                    },
                    buttonsStyling: false
                });
                fileInput.value = '';
                return;
            }

            // Validate file sizes
            for (let file of fileInput.files) {
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        title: 'File Too Large!',
                        text: `${file.name} is larger than 2MB. Please select smaller images.`,
                        icon: 'warning',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                    fileInput.value = '';
                    return;
                }
            }

            // Show loading
            Swal.fire({
                title: 'Uploading...',
                text: 'Please wait while we upload your images.',
                allowOutsideClick: false,
                showConfirmButton: false,
                willOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch('{{ route("admin.general.products.upload-images", $product->id) }}', {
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
                        text: 'Failed to upload images. Please try again.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                });
        }

        // Set image as primary
        function setPrimary(imageId) {
            Swal.fire({
                title: 'Set as Primary?',
                text: "This image will become the main product image.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, set it!',
                cancelButtonText: 'Cancel',
                customClass: {
                    confirmButton: 'btn btn-primary w-xs me-2 mt-2',
                    cancelButton: 'btn btn-secondary w-xs mt-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.value) {
                    fetch('{{ route("admin.general.products.set-primary", $product->id) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ image_id: imageId })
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
                        })
                        .catch(error => {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to set primary image.',
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'btn btn-primary w-xs mt-2'
                                },
                                buttonsStyling: false
                            });
                        });
                }
            });
        }

        // Delete image
        function deleteImage(imageId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This image will be permanently deleted!",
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
                    fetch(`{{ url('admin/general/products/images') }}/${imageId}`, {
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
                                text: 'Failed to delete image.',
                                icon: 'error',
                                customClass: {
                                    confirmButton: 'btn btn-primary w-xs mt-2'
                                },
                                buttonsStyling: false
                            });
                        });
                }
            });
        }
    </script>
@endsection
