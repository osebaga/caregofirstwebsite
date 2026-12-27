@extends('layouts.erp.master')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <h4 class="page-title fw-bold text-dark">Permission Management</h4>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-3">{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-xl-4 col-md-5">
                <div class="card border-0 border-top border-3 border-primary shadow-sm rounded-3 bg-white">
                    <div class="card-header bg-white border-0 pt-3">
                        <h5 class="card-title fw-bold text-dark mb-0">Add new Permission</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('permissions.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-dark">Permission Name
                                    <span class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control form-control-sm border-light-subtle"
                                    placeholder="Mfano: approve_expenses" required>
                            </div>
                            <button type="submit"
                                class="btn btn-sm btn-primary text-dark w-100 fw-semibold py-2 shadow-sm">Save
                                Permission</button>
                        </form>
                    </div>
                </div>
            </div>

          <div class="col-xl-8 col-md-7">
    <div class="card border-0 shadow-sm rounded-3 bg-white">
        <div class="card-header bg-white border-0 pt-3">
            <h5 class="card-title fw-bold text-dark mb-0">Permissions List</h5>
        </div>
        <div class="card-body p-0">
            <div class="p-3 bg-light-subtle border-bottom">
                <span class="text-secondary small fw-medium">Total Permissions: <strong class="text-dark">{{ count($permissions) }}</strong></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0"  id="datatable_2">
                    <thead class="table-light text-secondary small sticky-top" style="z-index: 1;">
                        <tr>
                            <th class="ps-3" style="width: 10%;">#</th>
                            <th style="width: 65%;">Permission Name</th>
                            <th class="text-end pe-3" style="width: 25%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="fs-13">
                        @forelse ($permissions as $index => $perm)
                            <tr>
                                <td class="ps-3 text-muted fw-medium">{{ $index + 1 }}</td>
                                <td>
                                    <code class="text-dark fw-semibold fs-12">{{ $perm->name }}</code>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex align-items-center gap-2">
                                        <button type="button"
                                            class="btn btn-success btn-sm fw-semibold text-decoration-none edit-perm-btn"
                                            data-id="{{ $perm->id }}"
                                            data-name="{{ $perm->name }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editPermModal"
                                            style="font-size: 12px;">
                                            Edit
                                        </button>

                                        <form action="{{ route('permissions.destroy', $perm->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this permission?');"
                                            class="m-0 p-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-danger btn-sm fw-semibold text-decoration-none"
                                                style="font-size: 12px;">
                                            Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    No permissions available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
        </div>
    </div>

    <div class="modal fade" id="editPermModal" tabindex="-1" aria-labelledby="editPermModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light py-2.5">
                    <h6 class="modal-title fw-bold text-dark" id="editPermModalLabel">Edit Permission</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        style="font-size: 10px;"></button>
                </div>
                <form id="editPermForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body py-3">
                        <div class="mb-1">
                            <label class="form-label small fw-semibold text-dark">Name of Permission</label>
                            <input type="text" name="name" id="edit_perm_name" class="form-control form-control-sm"
                                required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-dark fw-medium"
                            data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-sm btn-primary text-dark fw-medium px-3">Save Permission</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-perm-btn');
            const editForm = document.getElementById('editPermForm');
            const editNameInput = document.getElementById('edit_perm_name');

            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const permId = this.getAttribute('data-id');
                    const permName = this.getAttribute('data-name');

                    editForm.action = `/permissions/update/${permId}`;
                    editNameInput.value = permName;
                });
            });
        });
    </script>
@endsection
