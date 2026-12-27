@extends('layouts.erp.master')

@section('title', 'Customer Lists')

@section('content')

    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-xl font-bold">@yield('title')</h2>

        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Customer</button>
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
                                    <th>Mobile Phone</th>
                                    <th>Address</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($customers as $customer)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $customer->name }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td>{{ $customer->address }}</td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $customer->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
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
                    @foreach ($customers as $customer)
                        <div class="modal fade" id="editModal{{ $customer->id }}" tabindex="-1" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog">
                                <form action="{{ route('customers.update', $customer->id) }}" method="POST"
                                    class="modal-content">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5>Edit Customer</h5>
                                    </div>

                                    <div class="modal-body">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ $customer->name }}"
                                            class="form-control mb-2" required>
                                        <label>Mobile Phone</label>
                                        <input type="text" name="phone" value="{{ $customer->phone }}"
                                            class="form-control mb-2" required onkeypress="return /[0-9]/i.test(event.key)"
                                            maxlength="10">
                                        <label>
                                            <Address></Address>
                                        </label>
                                        <input type="text" name="address" value="{{ $customer->address }}"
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

                <div class="modal fade" id="addModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
                    <div class="modal-dialog">
                        <form action="{{ route('customers.store') }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5>Register Customer</h5>
                            </div>
                            <div class="modal-body">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>

                                <label class="form-label">Mobile Phone</label>
                                <input type="text" name="phone" class="form-control"
                                    onkeypress="return /[0-9]/i.test(event.key)" required maxlength="10">

                                <label class="form-label">Address</label>
                                <input type="text" name="address" class="form-control" required>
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
