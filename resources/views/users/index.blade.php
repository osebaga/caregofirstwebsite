@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center p-3 bg-white rounded-3 shadow-sm border-0">
                <div>
                    <h4 class="page-title mb-1 fw-bold text-dark">👥 User & Staff Management</h4>
                    <p class="text-dark mb-0 fs-12">Control system access, handle identification records, assign branch warehouses, and monitor statuses.</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <button type="button" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="las la-plus me-1 fs-14"></i> Add New User
                    </button>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 mb-3 bg-white">
        <div class="card-body p-3">
            <form action="{{ route('users.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">Search Identity</label>
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Search by name, email, phone, ID number...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fs-12 fw-bold text-dark mb-1">Filter Role</label>
                    <select name="role" class="form-select form-select-sm">
                        <option value="">-- All Roles --</option>
                        <option value="admin" {{ $role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ $role == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="cashier" {{ $role == 'cashier' ? 'selected' : '' }}>Cashier</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary btn-sm w-100 fw-bold me-1"><i class="fas fa-filter me-1"></i> Filter</button>
                    <a href="{{ route('users.index') }}" class="btn btn-light border btn-sm w-100 fw-bold text-dark">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light fs-11 text-uppercase fw-bold text-dark">
                        <tr>
                            <th class="ps-3 py-3" style="width: 10%;">ID Reference</th>
                            <th>Staff Name</th>
                            <th>Contact Details</th>
                            <th>Identification Info</th>
                            <th>Assigned Warehouse</th>
                            <th>Role</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 10%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fs-13">
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-3 py-3 fw-mono text-dark">
                                    <strong>{{ $user->prefix ?? 'STF' }}</strong>-{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="fw-bold text-dark">{{ $user->name }}</td>
                                <td>
                                    <span class="d-block text-dark"><i class="far fa-envelope text-dark me-1 fs-11"></i>{{ $user->email }}</span>
                                    <small class="text-dark"><i class="fas fa-phone-alt text-dark me-1 fs-10"></i>{{ $user->phone ?? 'N/A' }}</small>
                                </td>
                                <td>
                                    @if($user->identification_number)
                                        <span class="d-block text-dark fw-semibold">{{ $user->identification_number }}</span>
                                        <small class="text-dark text-uppercase fs-11">{{ $user->identification_type ?? 'ID Doc' }}</small>
                                    @else
                                        <span class="text-dark fs-11 italic">Not Provided</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->warehouse)
                                        <span class="badge bg-light text-dark border px-2 py-1 fs-12">
                                             {{ $user->warehouse->name }}
                                        </span>
                                    @else
                                        <span class="text-dark fs-12 italic">Global / All Access</span>
                                    @endif
                                </td>
                                <td>
                                    @if($user->role == 'admin')
                                        <span class="badge bg-danger-subtle text-danger px-2.5 py-1 fs-11">Admin</span>
                                    @elseif($user->role == 'manager')
                                        <span class="badge bg-info-subtle text-info px-2.5 py-1 fs-11">Manager</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-dark px-2.5 py-1 fs-11">Cashier</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($user->is_active)
                                        <span class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-20 px-2 rounded-pill fw-bold fs-11">Active</span>
                                    @else
                                        <span class="badge bg-danger text-danger bg-opacity-10 border border-danger border-opacity-20 px-2 rounded-pill fw-bold fs-11">Suspended</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-light border text-primary px-2"
                                                data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}" title="Edit Details">
                                            <i class="las la-edit fs-16"></i>
                                        </button>
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border text-danger px-2 border-start-0" {{ auth()->id() == $user->id ? 'disabled' : '' }}>
                                                <i class="las la-trash-alt fs-16"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="editUserModal{{ $user->id }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow">
                                        <div class="modal-header bg-light">
                                            <h5 class="modal-title fw-bold text-dark fs-15"> Edit Staff Record: {{ $user->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body p-3 fs-13">
                                                <div class="row g-2 mb-3">
                                                    <div class="col-md-3">
                                                        <label class="form-label fw-semibold text-dark mb-1">Prefix</label>
                                                        <input type="text" name="prefix" value="{{ $user->prefix }}" class="form-control form-control-sm" placeholder="e.g. EMP, CSH">
                                                    </div>
                                                    <div class="col-md-5">
                                                        <label class="form-label fw-semibold text-dark mb-1">Full Name</label>
                                                        <input type="text" name="name" value="{{ $user->name }}" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold text-dark mb-1">Phone Number</label>
                                                        <input type="text" name="phone" value="{{ $user->phone }}" class="form-control form-control-sm" placeholder="e.g. +255...">
                                                    </div>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold text-dark mb-1">Email Address</label>
                                                        <input type="email" name="email" value="{{ $user->email }}" class="form-control form-control-sm" required>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label fw-semibold text-dark mb-1">ID Type</label>
                                                        <select name="identification_type" class="form-select form-select-sm">
                                                            <option value="National ID" {{ $user->identification_type == 'National ID' ? 'selected' : '' }}>National ID (NIDA)</option>
                                                            <option value="Passport" {{ $user->identification_type == 'Passport' ? 'selected' : '' }}>Passport</option>
                                                            <option value="Voter ID" {{ $user->identification_type == 'Voter ID' ? 'selected' : '' }}>Voter ID</option>
                                                            <option value="Driving License" {{ $user->identification_type == 'Driving License' ? 'selected' : '' }}>Driving License</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label fw-semibold text-dark mb-1">ID Number</label>
                                                        <input type="text" name="identification_number" value="{{ $user->identification_number }}" class="form-control form-control-sm" placeholder="ID Number...">
                                                    </div>
                                                </div>
                                                <div class="row g-2 mb-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold text-dark mb-1">Account Role</label>
                                                        <select name="role" class="form-select form-select-sm" required>
                                                            <option value="cashier" {{ $user->role == 'cashier' ? 'selected' : '' }}>Cashier</option>
                                                            <option value="manager" {{ $user->role == 'manager' ? 'selected' : '' }}>Manager</option>
                                                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold text-dark mb-1">Assigned Warehouse</label>
                                                        <select name="warehouse_id" class="form-select form-select-sm">
                                                            <option value="">-- All Warehouses (Global) --</option>
                                                            @foreach($warehouses as $wh)
                                                                <option value="{{ $wh->id }}" {{ $user->warehouse_id == $wh->id ? 'selected' : '' }}>{{ $wh->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold text-dark mb-1">Access Status</label>
                                                        <select name="status" class="form-select form-select-sm" required>
                                                            <option value="1" {{ $user->is_active ? 'selected' : '' }}>Active Allowed</option>
                                                            <option value="0" {{ !$user->is_active ? 'selected' : '' }}>Suspended/Blocked</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="bg-light p-3 rounded border border-dashed">
                                                    <small class="text-primary d-block fw-bold mb-1">Modify Password (Optional)</small>
                                                    <div class="row g-2">
                                                        <div class="col-6">
                                                            <input type="password" name="password" class="form-control form-control-sm" placeholder="New password profile">
                                                        </div>
                                                        <div class="col-6">
                                                            <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Confirm password">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light p-2">
                                                <button type="button" class="btn btn-sm btn-light border fw-bold" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-sm btn-primary fw-bold">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-dark">No system user configurations match your filter profiles.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3 border-top bg-light-subtle">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-dark fs-15">➕ Create System User Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body p-3 fs-13">
                    <div class="row g-2 mb-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark mb-1">Prefix</label>
                            <input type="text" name="prefix" class="form-control form-control-sm" placeholder="e.g. EMP, CSH">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-dark mb-1">Full Name</label>
                            <input type="text" name="name" class="form-control form-control-sm" placeholder="Enter full name..." required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark mb-1">Phone Number</label>
                            <input type="text" name="phone" class="form-control form-control-sm" placeholder="e.g. +255...">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark mb-1">Email Address</label>
                            <input type="email" name="email" class="form-control form-control-sm" placeholder="username@domain.com" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark mb-1">ID Type</label>
                            <select name="identification_type" class="form-select form-select-sm">
                                <option value="National ID" selected>National ID (NIDA)</option>
                                <option value="Passport">Passport</option>
                                <option value="Voter ID">Voter ID</option>
                                <option value="Driving License">Driving License</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark mb-1">ID  Number</label>
                            <input type="text" name="identification_number" class="form-control form-control-sm" placeholder="Document code reference...">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark mb-1">Assign Role</label>
                            <select name="role" class="form-select form-select-sm" required>
                                <option value="cashier" selected>Cashier</option>
                                <option value="manager">Manager</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark mb-1">Default Warehouse</label>
                            <select name="warehouse_id" class="form-select form-select-sm">
                                <option value="">-- All Warehouses (Global) --</option>
                                @foreach($warehouses as $wh)
                                    <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark mb-1">Initial Status</label>
                            <select name="status" class="form-select form-select-sm" required>
                                <option value="1" selected>Active Allowed</option>
                                <option value="0">Suspended/Blocked</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-semibold text-dark mb-1">Password</label>
                            <input type="file" name="image" class="form-control form-control-sm" placeholder="Min 8 characters" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold text-dark mb-1">Password</label>
                            <input type="password" name="password" class="form-control form-control-sm" placeholder="Min 8 characters" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-semibold text-dark mb-1">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-sm" placeholder="Repeat password" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2">
                    <button type="button" class="btn btn-sm btn-light border fw-bold" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold">Deploy User Profile</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
