@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center p-3 bg-white rounded-3 shadow-sm border-0">
                <div>
                    <h4 class="page-title mb-1 fw-bold text-dark">Spatie Access Management</h4>
                    <p class="text-dark mb-0 fs-12">Fine-tune system roles and capability maps directly using Spatie permissions infrastructure.</p>
                </div>
                <div class="mt-2 mt-md-0">
                    <button type="button" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                        <i class="las la-plus me-1 fs-14"></i> Create New Spatie Role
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

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">Active Guard Roles ('web')</h6>
                </div>
                <div class="card-body p-2">
                    <div class="list-group list-group-flush">
                        @foreach($roles as $role)
                            <div class="list-group-item d-flex justify-content-between align-items-center py-2.5 px-2 border border-light-subtle mb-2 rounded-3 bg-white shadow-xs">
                                <div>
                                    <h6 class="mb-0 fw-bold text-dark fs-14">{{ $role->name }}</h6>
                                    <span class="badge bg-dark-subtle text-dark font-monospace fs-10 mt-1">Guard: {{ $role->guard_name }}</span>
                                    <span class="badge bg-primary-subtle text-primary ms-1 fs-10">{{ $role->permissions->count() }} Perms</span>
                                </div>
                                <div>
                                    @if($role->name !== 'admin' && $role->name !== 'manager' && $role->name !== 'cashier')
                                        <button type="button" class="btn btn-sm btn-primary fw-bold px-2 py-1 fs-12 shadow-sm"
                                                data-bs-toggle="modal" data-bs-target="#spatieMatrixModal{{ $role->id }}">
                                            <i class="las la-shield-alt fs-14"></i> Permissions
                                        </button>
                                    @else
                                        <span class="badge bg-danger text-danger bg-opacity-10 border border-danger border-opacity-20 px-2.5 py-1 rounded-pill fw-bold fs-10">All Granted</span>
                                    @endif
                                </div>
                            </div>

                            <div class="modal fade" id="spatieMatrixModal{{ $role->id }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header bg-light border-bottom">
                                            <h5 class="modal-title fw-bold text-dark fs-15">Spatie Authorization Matrix: {{ $role->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('roles.update', $role->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body p-3">
                                                @foreach($permissionsGrouped as $moduleName => $permissions)
                                                    <div class="mb-3 border border-light-subtle rounded-3 p-3 bg-light-subtle">
                                                        <h6 class="text-primary text-uppercase fw-bold fs-11 mb-2 tracking-wider border-bottom pb-1.5">
                                                            {{ strtoupper($moduleName) }} Module Scope Matrix
                                                        </h6>
                                                        <div class="row g-2">
                                                            @foreach($permissions as $perm)
                                                                <div class="col-md-4 col-sm-6">
                                                                    <div class="form-check form-switch bg-white p-2 rounded-3 border shadow-sm d-flex align-items-center justify-content-between">
                                                                        <label class="form-check-label fs-12 fw-semibold text-dark text-truncate me-2 cursor-pointer" for="spatieCheck{{ $role->id }}_{{ $perm->id }}">
                                                                            {{ ucwords(str_replace('_', ' ', $perm->name)) }}
                                                                        </label>
                                                                        <input class="form-check-input float-none m-0 cursor-pointer" type="checkbox" name="permissions[]" value="{{ $perm->name }}" id="spatieCheck{{ $role->id }}_{{ $perm->id }}"
                                                                            {{ $role->hasPermissionTo($perm->name) ? 'checked' : '' }}>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <div class="modal-footer bg-light p-2 border-top">
                                                <button type="button" class="btn btn-sm btn-light border text-dark fw-bold" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-sm btn-primary fw-bold shadow-sm">Sync Spatie Keys</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">System Registered Spatie Permission Registry Keys</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive border rounded-3" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-sm align-middle mb-0">
                            <thead class="table-light fs-11 text-uppercase text-dark fw-bold sticky-top border-bottom">
                                <tr>
                                    <th class="ps-3 py-3">Extracted Module Group</th>
                                    <th>Spatie Permission Registry Key String</th>
                                    <th>Default Route Middleware Directives Mapping</th>
                                </tr>
                            </thead>
                            <tbody class="fs-12">
                                @foreach($permissionsGrouped as $module => $perms)
                                    @foreach($perms as $p)
                                        <tr>
                                            @if($loop->first)
                                                <td rowspan="{{ $perms->count() }}" class="ps-3 fw-bold text-dark border-end bg-light-subtle align-middle text-uppercase fs-11 tracking-wide" style="width: 25%;">
                                                    {{ $module }}
                                                </td>
                                            @endif
                                            <td style="width: 35%;">
                                                <code class="text-danger font-monospace fw-bold px-2 py-0.5 bg-danger-subtle rounded-2 fs-11">{{ $p->name }}</code>
                                            </td>
                                            <td class="text-dark py-2 pe-2">
                                                Protects system endpoints running under standard <code class="fs-10">can:{{ $p->name }}</code> authorizations parameters checks.
                                            </td>
                                        </tr>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addRoleModal" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title fw-bold text-dark fs-15">Create New Spatie Security Role Archetype</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('roles.store') }}" method="POST">
                @csrf
                <div class="modal-body p-3 fs-13">
                    <div class="mb-2">
                        <label class="form-label fw-bold text-dark mb-1">Role Unique Key Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="e.g., AUDITOR, WAREHOUSE_SUPERVISOR" required>
                        <small class="text-dark fs-11 d-block mt-1">String entries normalize to uppercase keys using default web guard channels.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light p-2 border-top">
                    <button type="button" class="btn btn-sm btn-light border text-dark fw-bold" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-primary fw-bold shadow-sm">Deploy Spatie Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
