@extends('layouts.erp.master')

@section('title', 'Supplier Lists')

@section('content')

    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-xl font-bold">@yield('title')</h2>

        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Supplier</button>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        {{-- <table class="table table-bordered mb-0"> --}}
                        <table class="table table-bordered table-striped" id="datatable_2">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Address</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($suppliers as $supplier)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $supplier->name }}</td>
                                        <td>{{ $supplier->phone }}</td>
                                        <td>{{ $supplier->email }}</td>
                                        <td>{{ $supplier->address }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $supplier->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Futa Jamii hii?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Edit Modal -->
                    @foreach ($suppliers as $supplier)
                        <div class="modal fade" id="editModal{{ $supplier->id }}" tabindex="-1" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog">
                                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST"
                                    class="modal-content">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5>Edit Supplier</h5>
                                    </div>

                                    <div class="modal-body">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ $supplier->name }}"
                                            class="form-control mb-2" required>

                                        <label>Mobile Phone</label>
                                        <input type="text" name="phone" onkeypress="return /[0-9]/i.test(event.key)"
                                            value="{{ $supplier->phone }}" class="form-control" required>
                                        <label>Email</label>
                                        <input type="email" name="email" value="{{ $supplier->email }}"
                                            class="form-control">

                                        <label>Address</label>
                                        <input type="text" name="address" value="{{ $supplier->address }}"
                                            class="form-control">
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                            Close
                                        </button>

                                        <button type="submit" class="btn btn-success">
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                    </tbody>
                    </table>
                </div>

                <div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog">
                        <form action="{{ route('suppliers.store') }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5>Register Supplier</h5>
                            </div>
                            <div class="modal-body">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required
                                    placeholder="eg John Doe">
                                <label class="form-label">Mobile Phone</label>
                                <input type="text" name="phone" onkeypress="return /[0-9]/i.test(event.key)"
                                    maxlength="10" class="form-control" placeholder="0xxxxxxxxx" required>

                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="admin@gmail.com">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" placeholder="Mtama">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">close</button>
                                <button type="submit" class="btn btn-primary">Save Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
