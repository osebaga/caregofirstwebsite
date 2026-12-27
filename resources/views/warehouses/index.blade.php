@extends('layouts.erp.master')

@section('title', 'Warehouse Lists')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-xl font-bold">@yield('title')</h2>

        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Warehouse</button>
        </div>
    </div>
    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body pt-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped" id="datatable_2">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Location</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($warehouses as $Warehouse)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $Warehouse->name }}</td>
                                        <td>{{ $Warehouse->location }}</td>

                                        <td class="text-end">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $Warehouse->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('warehouses.destroy', $Warehouse->id) }}" method="POST"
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
                    @foreach ($warehouses as $Warehouse)
                        <div class="modal fade" id="editModal{{ $Warehouse->id }}" tabindex="-1" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog">
                                <form action="{{ route('warehouses.update', $Warehouse->id) }}" method="POST"
                                    class="modal-content">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5>Edit Warehouse</h5>
                                    </div>

                                    <div class="modal-body">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ $Warehouse->name }}"
                                            class="form-control mb-2" required>

                                        <label>Location</label>
                                        <input type="text" name="location" value="{{ $Warehouse->location }}"
                                            class="form-control" required>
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

                <div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static"
                    data-bs-keyboard="false">
                    <div class="modal-dialog">
                        <form action="{{ route('warehouses.store') }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5>Register Warehouse</h5>
                            </div>
                            <div class="modal-body">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control" required>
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
    </div>
    @endsection
