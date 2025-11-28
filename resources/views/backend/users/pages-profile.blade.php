@extends('backend.layouts.vertical', ['title' => 'Profile'])
@php
    $admin = Auth::guard('admin')->user();
@endphp

@section('css')
    <style>
        .profile-cover {
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 0;
        }

        .profile-avatar {
            margin-top: -75px;
            border: 5px solid #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .stat-card {
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
@endsection

@section('content')
    <!-- Profile Cover -->
    <div class="row">
        <div class="col-12">
            <div class="card overflow-hidden mb-0">
                <div class="profile-cover"></div>
            </div>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5">
            <!-- Profile Info Card -->
            <div class="card">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        <img src="{{ $admin->avatar_url }}"
                             alt="{{ $admin->name }}"
                             class="rounded-circle avatar-xl">
                    </div>

                    <h4 class="mb-1">{{ $admin->name }}</h4>
                    <p class="text-muted mb-3">{{ $admin->role_display }}</p>

                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <button class="btn btn-primary btn-sm" onclick="openEditModal()">
                            <i class="bx bx-edit me-1"></i>Edit Profile
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="openPasswordModal()">
                            <i class="bx bx-lock me-1"></i>Change Password
                        </button>
                    </div>

                    <div class="text-start mt-4">
                        <h5 class="fs-15 mb-3">Information</h5>
                        <div class="table-responsive">
                            <table class="table table-borderless table-sm mb-0">
                                <tbody>
                                <tr>
                                    <td class="text-muted">
                                        <i class="bx bx-envelope me-2"></i>Email
                                    </td>
                                    <td class="text-end">{{ $admin->email }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        <i class="bx bx-user me-2"></i>Role
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-primary-subtle text-primary">
                                            {{ $admin->role_display }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        <i class="bx bx-check-circle me-2"></i>Status
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-{{ $admin->status_badge }}-subtle text-{{ $admin->status_badge }}">
                                            {{ $admin->status_text }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">
                                        <i class="bx bx-calendar me-2"></i>Member Since
                                    </td>
                                    <td class="text-end">{{ $admin->created_at->format('M d, Y') }}</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Account Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-card text-center p-3 bg-primary-subtle rounded">
                                <h3 class="mb-1 text-primary">{{ \App\Models\Order::count() }}</h3>
                                <p class="text-muted mb-0 fs-13">Total Orders</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-3 bg-success-subtle rounded">
                                <h3 class="mb-1 text-success">{{ \App\Models\Product::count() }}</h3>
                                <p class="text-muted mb-0 fs-13">Products</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-3 bg-info-subtle rounded">
                                <h3 class="mb-1 text-info">{{ \App\Models\User::count() }}</h3>
                                <p class="text-muted mb-0 fs-13">Customers</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center p-3 bg-warning-subtle rounded">
                                <h3 class="mb-1 text-warning">{{ \App\Models\Category::count() }}</h3>
                                <p class="text-muted mb-0 fs-13">Categories</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <!-- About Section -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">About</h5>
                </div>
                <div class="card-body">
                    <h6 class="mb-2">Administrator Access</h6>
                    <p class="text-muted mb-4">
                        As an administrator, you have full access to manage the PNK Store e-commerce platform.
                        You can manage products, orders, customers, categories, and all other aspects of the store.
                    </p>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-3">Permissions</h6>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Manage Products
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Manage Orders
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Manage Customers
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Manage Categories
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="mb-3">Access Level</h6>
                            <ul class="list-unstyled mb-0">
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    View Analytics
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Generate Reports
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    Manage Inventory
                                </li>
                                <li class="mb-2">
                                    <i class="bx bx-check-circle text-success me-2"></i>
                                    System Settings
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Profile Updated</h6>
                                <p class="text-muted mb-0 fs-13">
                                    Your profile information was updated
                                </p>
                                <small class="text-muted">{{ $admin->updated_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">Account Created</h6>
                                <p class="text-muted mb-0 fs-13">
                                    Your administrator account was created
                                </p>
                                <small class="text-muted">{{ $admin->created_at->format('M d, Y') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Modal -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="editProfileForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" value="{{ $admin->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" value="{{ $admin->email }}" required>
                        </div>
                        <div class="alert alert-info mb-0">
                            <i class="bx bx-info-circle me-2"></i>
                            Only name and email can be updated. Role and status are managed by super admin.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-save me-1"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="changePasswordForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Current Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="new_password" id="new_password" required minlength="8">
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="new_password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-lock me-1"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Open Edit Profile Modal
        function openEditModal() {
            const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
            modal.show();
        }

        // Open Change Password Modal
        function openPasswordModal() {
            const modal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
            modal.show();
        }

        // Handle Profile Update
        document.getElementById('editProfileForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('{{ route("admin.profile.update") }}', {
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
                        bootstrap.Modal.getInstance(document.getElementById('editProfileModal')).hide();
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
                        text: 'Failed to update profile.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                });
        });

        // Handle Password Change
        document.getElementById('changePasswordForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('{{ route("admin.profile.update-password") }}', {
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
                    if (data.success) {
                        bootstrap.Modal.getInstance(document.getElementById('changePasswordModal')).hide();
                        this.reset();
                        Swal.fire({
                            title: 'Success!',
                            text: data.message,
                            icon: 'success',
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
                        text: error.message || 'Failed to update password.',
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
