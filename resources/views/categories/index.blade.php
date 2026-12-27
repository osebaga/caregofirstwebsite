@extends('layouts.erp.master')

@section('title', 'Category Lists')

@section('content')

    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-xl font-bold">@yield('title')</h2>

        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Category</button>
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
                                    <th>Description</th>
                                    <th>Products</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>
                                        <td>
                                            <span class="badge bg-info text-dark">
                                                {{ $category->products_count }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $category->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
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
                    @foreach ($categories as $category)
                        <div class="modal fade" id="editModal{{ $category->id }}" tabindex="-1" data-bs-backdrop="static"
                            data-bs-keyboard="false">
                            <div class="modal-dialog">
                                <form action="{{ route('categories.update', $category->id) }}" method="POST"
                                    class="modal-content">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-header">
                                        <h5>Edit Category</h5>
                                    </div>

                                    <div class="modal-body">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ $category->name }}"
                                            class="form-control mb-2" required>

                                        <label>Description</label>
                                        <input type="text" name="description" value="{{ $category->description }}"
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
                        <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
                            @csrf
                            <div class="modal-header">
                                <h5>Register Category</h5>
                            </div>
                            <div class="modal-body">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" required>
                                <label class="form-label">Description</label>
                                <input type="text" name="description" class="form-control" required>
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
