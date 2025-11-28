@extends('backend.layouts.vertical', ['title' => 'Category List'])

@section('css')
    <style>
        .modal-dialog-scrollable .modal-body {
            max-height: calc(100vh - 250px);
            overflow-y: auto;
        }

        .modal-footer {
            position: sticky;
            bottom: 0;
            background: white;
            border-top: 1px solid #dee2e6;
            z-index: 1055;
            padding: 1rem;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
        }

        .category-row:hover {
            background-color: #f8f9fa;
        }

        .category-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 24px;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <h4 class="card-title mb-0">All Categories</h4>
                        <button type="button" class="btn btn-primary" onclick="openCreateModal()">
                            <i class="bx bx-plus me-1"></i>Add Category
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-centered mb-0">
                            <thead class="bg-light-subtle">
                            <tr>
                                <th>Category Name</th>
                                <th>Slug</th>
                                <th>Products Count</th>
                                <th>Created At</th>
                                <th style="width: 100px;">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($categories as $category)
                                <tr class="category-row">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="category-icon bg-primary-subtle text-primary me-3">
                                                <i class="bx bx-category"></i>
                                            </div>
                                            <div>
                                                <h5 class="fs-14 mb-0 text-dark">{{ $category->name }}</h5>
                                                @if($category->description)
                                                    <small class="text-muted">{{ Str::limit($category->description, 50) }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <code>{{ $category->slug }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-info fs-6">
                                            {{ $category->products_count }} Products
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $category->created_at->format('M d, Y') }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-warning" onclick="editCategory({{ $category->id }})" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteCategory({{ $category->id }})" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="bx bx-category fs-48 text-muted d-block mb-2"></i>
                                        <p class="text-muted mb-0">No categories found.</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} entries
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-rounded mb-0">
                                {{-- Previous Page Link --}}
                                @if ($categories->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">«</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">«</a>
                                    </li>
                                @endif

                                {{-- Pagination Elements --}}
                                @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                                    @if ($page == $categories->currentPage())
                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                    @else
                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                    @endif
                                @endforeach

                                {{-- Next Page Link --}}
                                @if ($categories->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">»</a>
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

    <!-- Add/Edit Category Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white" id="categoryModalLabel">
                        <i class="bx bx-category me-2"></i>Add New Category
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form id="categoryForm">
                    @csrf
                    <input type="hidden" id="categoryId" name="category_id">
                    <input type="hidden" id="method" name="_method" value="POST">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Category Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug <small class="text-muted">(Auto-generated if empty)</small></label>
                            <input type="text" id="slug" name="slug" class="form-control" placeholder="auto-generated-slug">
                            <small class="text-muted">URL-friendly version of the name</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea id="description" name="description" class="form-control" rows="4" placeholder="Enter category description..."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bx bx-x me-1"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="bx bx-save me-1"></i>Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Auto-generate slug from name
        document.getElementById('name').addEventListener('input', function(e) {
            const slug = e.target.value
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/(^-|-$)/g, '');
            document.getElementById('slug').value = slug;
        });

        // Open Create Modal
        function openCreateModal() {
            document.getElementById('categoryForm').reset();
            document.getElementById('categoryId').value = '';
            document.getElementById('method').value = 'POST';
            document.getElementById('categoryModalLabel').innerHTML = '<i class="bx bx-category me-2"></i>Add New Category';
            new bootstrap.Modal(document.getElementById('categoryModal')).show();
        }

        // Edit Category
        function editCategory(id) {
            fetch(`{{ url('admin/general/category') }}/${id}`)
                .then(res => res.json())
                .then(category => {
                    document.getElementById('categoryId').value = category.id;
                    document.getElementById('method').value = 'PUT';
                    document.getElementById('name').value = category.name;
                    document.getElementById('slug').value = category.slug;
                    document.getElementById('description').value = category.description || '';

                    document.getElementById('categoryModalLabel').innerHTML = '<i class="bx bx-edit me-2"></i>Edit Category';
                    new bootstrap.Modal(document.getElementById('categoryModal')).show();
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to load category for editing.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                });
        }

        // Delete Category
        function deleteCategory(id) {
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
                buttonsStyling: false
            }).then((result) => {
                if (result.value) {
                    fetch(`{{ url('admin/general/category') }}/${id}`, {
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
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: data.message,
                                    icon: 'error',
                                    customClass: {
                                        confirmButton: 'btn btn-primary w-xs mt-2'
                                    },
                                    buttonsStyling: false
                                });
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to delete category.',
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

        // Submit Form
        document.getElementById('categoryForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const categoryId = document.getElementById('categoryId').value;
            const method = document.getElementById('method').value;
            const url = categoryId ? `{{ url('admin/general/category') }}/${categoryId}` : '{{ route("admin.general.category.store") }}';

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
                        bootstrap.Modal.getInstance(document.getElementById('categoryModal')).hide();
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
                        buttonsStyling: false
                    });
                });
        });
    </script>
@endsection
