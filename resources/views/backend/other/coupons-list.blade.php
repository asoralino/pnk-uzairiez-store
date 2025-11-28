@extends('backend.layouts.vertical', ['title' => 'Coupons Management'])

@php
    // Get coupons data directly in blade
    $coupons = \App\Models\Coupon::latest()->paginate(15);

    $stats = [
        'total' => \App\Models\Coupon::count(),
        'active' => \App\Models\Coupon::where('is_active', true)->count(),
        'inactive' => \App\Models\Coupon::where('is_active', false)->count(),
        'expired' => \App\Models\Coupon::where('expires_at', '<', now())->count(),
    ];
@endphp
@section('css')
@endsection

@section('content')
    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Coupons Management</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Coupons</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">Total Coupons</p>
                        </div>
                        <div class="flex-shrink-0">
                            <h5 class="text-muted fs-14 mb-0">
                                <i class="ri-arrow-right-up-line fs-13 align-middle text-success"></i>
                            </h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['total'] }}">{{ $stats['total'] }}</span>
                            </h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded fs-3">
                            <i class="bx bx-purchase-tag text-primary"></i>
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">Active</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['active'] }}">{{ $stats['active'] }}</span>
                            </h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="bx bx-check-circle text-success"></i>
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">Inactive</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['inactive'] }}">{{ $stats['inactive'] }}</span>
                            </h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-danger-subtle rounded fs-3">
                            <i class="bx bx-x-circle text-danger"></i>
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <p class="text-uppercase fw-medium text-muted mb-0">Expired</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['expired'] }}">{{ $stats['expired'] }}</span>
                            </h4>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="bx bx-time text-warning"></i>
                        </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Coupons Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <h5 class="card-title mb-0 flex-grow-1">All Coupons</h5>
                        <div class="flex-shrink-0">
                            <button class="btn btn-primary btn-sm" onclick="openAddModal()">
                                <i class="ri-add-line align-bottom me-1"></i> Add New Coupon
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 50px;">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="checkAll">
                                    </div>
                                </th>
                                <th scope="col">Code</th>
                                <th scope="col">Type</th>
                                <th scope="col">Value</th>
                                <th scope="col">Min. Amount</th>
                                <th scope="col">Usage</th>
                                <th scope="col">Expires At</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($coupons as $coupon)
                                <tr>
                                    <th scope="row">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value="{{ $coupon->id }}">
                                        </div>
                                    </th>
                                    <td>
                                        <strong class="text-primary">{{ $coupon->code }}</strong>
                                    </td>
                                    <td>
                                    <span class="badge bg-{{ $coupon->type_badge }}-subtle text-{{ $coupon->type_badge }}">
                                        {{ ucfirst($coupon->type) }}
                                    </span>
                                    </td>
                                    <td>
                                        @if($coupon->type === 'percentage')
                                            {{ number_format($coupon->value, 0) }}%
                                        @else
                                            ${{ number_format($coupon->value, 2) }}
                                        @endif
                                    </td>
                                    <td>${{ number_format($coupon->minimum_amount, 2) }}</td>
                                    <td>
                                    <span class="text-muted">
                                        {{ $coupon->used_count }}
                                        @if($coupon->usage_limit)
                                            / {{ $coupon->usage_limit }}
                                        @else
                                            / ∞
                                        @endif
                                    </span>
                                    </td>
                                    <td>
                                        @if($coupon->expires_at)
                                            <span class="{{ $coupon->expires_at->isPast() ? 'text-danger' : '' }}">
                                            {{ $coupon->expires_at->format('M d, Y') }}
                                        </span>
                                        @else
                                            <span class="text-muted">No expiry</span>
                                        @endif
                                    </td>
                                    <td>
                                    <span class="badge bg-{{ $coupon->status_badge }}-subtle text-{{ $coupon->status_badge }}">
                                        {{ $coupon->status_text }}
                                    </span>
                                    </td>
                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);"
                                                       onclick="editCoupon({{ $coupon->id }})">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="javascript:void(0);"
                                                       onclick="toggleStatus({{ $coupon->id }})">
                                                        <i class="ri-toggle-fill align-bottom me-2 text-muted"></i>
                                                        {{ $coupon->is_active ? 'Deactivate' : 'Activate' }}
                                                    </a>
                                                </li>
                                                <li class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-danger" href="javascript:void(0);"
                                                       onclick="deleteCoupon({{ $coupon->id }})">
                                                        <i class="ri-delete-bin-fill align-bottom me-2"></i> Delete
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="ri-coupon-3-line fs-1"></i>
                                            <p class="mt-3">No coupons found. Create your first coupon!</p>
                                            <button class="btn btn-primary btn-sm" onclick="openAddModal()">
                                                <i class="ri-add-line me-1"></i> Add Coupon
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($coupons->hasPages())
                        <div class="d-flex justify-content-end mt-3">
                            {{ $coupons->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Coupon Modal -->
    <div class="modal fade" id="couponModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New Coupon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="couponForm">
                    @csrf
                    <input type="hidden" id="couponId" name="coupon_id">
                    <input type="hidden" id="formMethod" value="POST">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Coupon Code <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control text-uppercase" id="code" name="code"
                                       placeholder="e.g., SAVE20" required maxlength="50">
                                <button class="btn btn-outline-secondary" type="button" onclick="generateCode()">
                                    <i class="ri-refresh-line"></i>
                                </button>
                            </div>
                            <small class="text-muted">Code will be automatically uppercase</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Discount Type <span class="text-danger">*</span></label>
                                    <select class="form-select" id="type" name="type" required>
                                        <option value="percentage">Percentage (%)</option>
                                        <option value="fixed">Fixed Amount ($)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Discount Value <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="value" name="value"
                                           placeholder="e.g., 20" required min="0" step="0.01">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Minimum Amount ($)</label>
                                    <input type="number" class="form-control" id="minimum_amount" name="minimum_amount"
                                           placeholder="0.00" min="0" step="0.01">
                                    <small class="text-muted">Minimum order amount to apply coupon</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Usage Limit</label>
                                    <input type="number" class="form-control" id="usage_limit" name="usage_limit"
                                           placeholder="Unlimited" min="1">
                                    <small class="text-muted">Leave empty for unlimited</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Expiry Date</label>
                            <input type="date" class="form-control" id="expires_at" name="expires_at"
                                   min="{{ date('Y-m-d') }}">
                            <small class="text-muted">Leave empty for no expiration</small>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Save Coupon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        let couponModal;

        // Initialize modal
        document.addEventListener('DOMContentLoaded', function() {
            couponModal = new bootstrap.Modal(document.getElementById('couponModal'));
        });

        // Open Add Modal
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Coupon';
            document.getElementById('couponForm').reset();
            document.getElementById('couponId').value = '';
            document.getElementById('formMethod').value = 'POST';
            document.getElementById('is_active').checked = true;
            couponModal.show();
        }

        // Edit Coupon
        function editCoupon(id) {
            fetch(`/admin/coupons/${id}/edit`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const coupon = data.coupon;
                        document.getElementById('modalTitle').textContent = 'Edit Coupon';
                        document.getElementById('couponId').value = coupon.id;
                        document.getElementById('formMethod').value = 'PUT';
                        document.getElementById('code').value = coupon.code;
                        document.getElementById('type').value = coupon.type;
                        document.getElementById('value').value = coupon.value;
                        document.getElementById('minimum_amount').value = coupon.minimum_amount;
                        document.getElementById('usage_limit').value = coupon.usage_limit || '';
                        document.getElementById('expires_at').value = coupon.expires_at ? coupon.expires_at.split('T')[0] : '';
                        document.getElementById('is_active').checked = coupon.is_active;
                        couponModal.show();
                    }
                });
        }

        // Handle Form Submit
        document.getElementById('couponForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const couponId = document.getElementById('couponId').value;
            const method = document.getElementById('formMethod').value;
            const formData = new FormData(this);

            // Convert checkbox to 1 or 0
            formData.set('is_active', document.getElementById('is_active').checked ? 1 : 0);

            const url = couponId ? `/admin/coupons/${couponId}` : '/admin/coupons';

            if (method === 'PUT') {
                formData.append('_method', 'PUT');
            }

            fetch(url, {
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
                        couponModal.hide();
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
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'Failed to save coupon.',
                        icon: 'error',
                        customClass: {
                            confirmButton: 'btn btn-primary w-xs mt-2'
                        },
                        buttonsStyling: false
                    });
                });
        });

        // Generate Random Code
        function generateCode() {
            fetch('/admin/coupons/generate-code')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('code').value = data.code;
                    }
                });
        }

        // Toggle Status
        function toggleStatus(id) {
            fetch(`/admin/coupons/${id}/toggle-status`, {
                method: 'POST',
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
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    }
                });
        }

        // Delete Coupon
        function deleteCoupon(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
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
                    fetch(`/admin/coupons/${id}`, {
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
                        });
                }
            });
        }

        // Check All Checkboxes
        document.getElementById('checkAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection
