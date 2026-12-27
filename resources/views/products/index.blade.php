@extends('layouts.erp.master')

@section('title', 'Product Lists')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="text-xl font-bold">@yield('title')</h2>
        </div>
        <div class="col-md-6 text-end">
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">
                + Add Product
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('error') }}</div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-body pt-3">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped align-middle" id="datatable_2">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-top-0">ID</th>
                                    <th class="border-top-0">Image</th>
                                    <th class="border-top-0">Name</th>
                                    <th class="border-top-0">Brand</th>
                                    <th class="border-top-0">Units</th>
                                    <th class="border-top-0">SKU</th>
                                    <th class="border-top-0">Category</th>
                                    <th class="border-top-0">Selling Price</th>
                                    <th class="border-top-0">Quantity (Kiasi Kilichopo)</th>
                                    <th class="border-top-0">Reorder Level</th>
                                    <th class="border-top-0">Status</th>
                                    <th class="border-top-0">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($products as $product)
                                    <tr class="border-b">
                                        <td>{{ $i++ }}</td>
                                        <td class="p-2 text-center" style="width: 70px;">
                                            @if ($product->image && file_exists(public_path('uploads/products/' . $product->image)))
                                                <img src="{{ asset('uploads/products/' . $product->image) }}"
                                                    alt="Product Image"
                                                    style="width: 45px; height: 45px; object-fit: cover;"
                                                    class="rounded shadow-sm border">
                                            @else
                                                <div class="bg-light rounded text-dark d-flex align-items-center justify-content-center mx-auto shadow-xs border"
                                                    style="width: 45px; height: 45px; font-size: 10px;">
                                                    No Img
                                                </div>
                                            @endif
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        {{-- <td class="p-3">{{ $product->brand->name ?? 'Generic / No Brand' }}</td> --}}
                                        {{-- <td>{{ $product->brands->pluck('name')->implode(', ') ?: 'Haina Brand' }}</td> --}}
                                        <td>
                                            @forelse($product->brands as $brand)
                                                <span class="badge bg-light text-dark border rounded-pill px-2 me-1">
                                                    {{ $brand->name }}
                                                </span>
                                            @empty
                                                <span class="text-dark small">Haina Brand</span>
                                            @endforelse
                                        </td>
                                        <td>{{ $product->unit->name }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td>{{ $product->category->name }}</td>
                                        <td class="p-3 fw-bold text-success">{{ number_format($product->selling_price, 2) }}
                                        </td>
                                        <td>
                                            @if ($product->stock_quantity <= $product->reorder_level)
                                                <span class="badge bg-warning text-dark fw-bold">
                                                    {{ $product->stock_quantity }} {{ $product->unit->short_name ?? '' }} ⚠
                                                    Low
                                                </span>
                                            @else
                                                {{ $product->stock_quantity }} <span
                                                    class="text-dark fs-11">{{ $product->unit->short_name ?? '' }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->reorder_level }}
                                            {{ $product->unit->short_name ?? '' }}</td>
                                        <td>
                                            @php
                                                $stock = $product->stock_quantity;
                                                $reorder = $product->reorder_level;
                                            @endphp

                                            @if ($stock == 0)
                                                <span class="badge bg-danger">Out of Stock</span>
                                            @elseif($stock <= $reorder)
                                                <span class="badge bg-warning text-dark">Low Stock</span>
                                            @else
                                                <span class="badge bg-success">Available</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#editModal{{ $product->id }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('inventory.products.destroy', $product->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this product?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="editModal{{ $product->id }}" tabindex="-1" role="dialog"
                                        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header bg-warning text-dark">
                                                    <h6 class="modal-title m-0 fw-bold">⚙️ Edit Product:
                                                        {{ $product->name }}</h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form method="POST" action="{{ route('inventory.products.update', $product->id) }}"
                                                    class="needs-validation" enctype="multipart/form-data" novalidate>
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body text-start">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Product Name</label>
                                                                <input type="text" class="form-control form-control-sm"
                                                                    name="name" value="{{ $product->name }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Select
                                                                    Category</label>
                                                                <select class="form-select form-select-sm"
                                                                    name="category_id" required>
                                                                    @foreach ($categories as $category)
                                                                        <option value="{{ $category->id }}"
                                                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                                            {{ $category->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Chagua Brand (Unaweza
                                                                    kuchagua zaidi ya moja)</label>
                                                                <select class="form-select form-select-sm"
                                                                    name="brand_ids[]" multiple
                                                                    data-placeholder="Chagua Brand...">
                                                                    <option value="">-- No Brand / Generic --
                                                                    </option>
                                                                    @foreach ($brands as $brand)
                                                                        <option value="{{ $brand->id }}"
                                                                            {{ $product->brands->contains($brand->id) ? 'selected' : '' }}>
                                                                            {{ $brand->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Unit of
                                                                    Measurement</label>
                                                                <select class="form-select form-select-sm" name="unit_id"
                                                                    required>
                                                                    @foreach ($units as $unit)
                                                                        <option value="{{ $unit->id }}"
                                                                            {{ $product->unit_id == $unit->id ? 'selected' : '' }}>
                                                                            {{ $unit->name }} ({{ $unit->short_name }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Selling Price</label>
                                                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01"
                                                                    class="form-control form-control-sm"
                                                                    name="selling_price"
                                                                    value="{{ $product->selling_price }}" required>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <label class="form-label fw-semibold">Reorder Level</label>
                                                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" class="form-control form-control-sm"
                                                                    name="reorder_level"
                                                                    value="{{ $product->reorder_level }}" required>
                                                            </div>

                                                            <div class="col-md-12 border-top pt-3 mt-2">
                                                                <h6 class="text-primary">Website Catalogue Details</h6>
                                                                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_website_visible" value="1" @checked($product->is_website_visible)><label class="form-check-label">Show this product on public website</label></div>
                                                                <label class="form-label">Website summary</label><textarea class="form-control form-control-sm mb-2" name="summary" maxlength="500" rows="2">{{ $product->summary }}</textarea>
                                                                <label class="form-label">Website description</label><textarea class="form-control form-control-sm" name="description" rows="3">{{ $product->description }}</textarea>
                                                            </div>

                                                            <div class="col-md-12">
                                                                <label class="form-label fw-semibold">Change Product
                                                                    Image</label>
                                                                <div class="d-flex align-items-center gap-3 mb-2">
                                                                    <div class="text-center">
                                                                        <span class="d-block text-dark fs-11 mb-1">Current
                                                                            Image</span>
                                                                        @if ($product->image && file_exists(public_path('uploads/products/' . $product->image)))
                                                                            <img src="{{ asset('uploads/products/' . $product->image) }}"
                                                                                style="width: 60px; height: 60px; object-fit: cover;"
                                                                                class="rounded border">
                                                                        @else
                                                                            <div class="bg-light rounded border text-dark d-flex align-items-center justify-content-center"
                                                                                style="width: 60px; height: 60px; font-size: 10px;">
                                                                                No Img</div>
                                                                        @endif
                                                                    </div>
                                                                    <div class="text-dark"><i
                                                                            class="las la-arrow-right fs-20"></i></div>
                                                                    <div class="text-center">
                                                                        <span class="d-block text-dark fs-11 mb-1">New
                                                                            Preview</span>
                                                                        <img id="edit_preview_{{ $product->id }}"
                                                                            src="#" alt="Preview"
                                                                            style="width: 60px; height: 60px; object-fit: cover; display: none;"
                                                                            class="rounded border border-primary">
                                                                        <div id="edit_placeholder_{{ $product->id }}"
                                                                            class="bg-light rounded border text-dark d-flex align-items-center justify-content-center"
                                                                            style="width: 60px; height: 60px; font-size: 10px;">
                                                                            Waiting...</div>
                                                                    </div>
                                                                </div>
                                                                <input type="file"
                                                                    class="form-control form-control-sm edit-image-input"
                                                                    name="image" data-id="{{ $product->id }}"
                                                                    accept="image/*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit"
                                                            class="btn btn-warning btn-sm fw-bold">Update Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success">
                    <h6 class="modal-title m-0 text-white">Product Form Register</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('inventory.products.store') }}" class="needs-validation" enctype="multipart/form-data"
                    novalidate>
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Product Name</label>
                                <input type="text" class="form-control form-control-sm" id="uppercase-mask"
                                    name="name" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Category</label>
                                <select class="form-select form-select-sm" name="category_id" required>
                                    <option value="">-- Choose Category --</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Select Brand</label>
                                <div class="input-group input-group-sm">
                                    <select class="form-select" name="brand_ids[]" id="brandSelect" name="brand_ids[]"
                                        multiple data-placeholder="Chagua Brand...">
                                        <option value="">-- No Brand / Generic --</option>
                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                                        data-bs-target="#quickBrandModal"><i class="las la-plus"></i></button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Unit of Measurement (UoM)</label>
                                <div class="input-group input-group-sm">
                                    <select class="form-select" name="unit_id" id="unitSelect" required>
                                        <option value="">-- Select Unit --</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}
                                                ({{ $unit->short_name }})</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-primary" type="button" data-bs-toggle="modal"
                                        data-bs-target="#quickUnitModal"><i class="las la-plus"></i></button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Selling Price</label>
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" class="form-control form-control-sm"
                                    name="selling_price" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Reorder Level</label>
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" class="form-control form-control-sm" name="reorder_level"
                                    value="10" required>
                            </div>

                            <div class="col-md-12 border-top pt-3 mt-2">
                                <h6 class="text-primary">Website Catalogue Details</h6>
                                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="is_website_visible" value="1"><label class="form-check-label">Show this product on public website</label></div>
                                <label class="form-label">Website summary</label><textarea class="form-control form-control-sm mb-2" name="summary" maxlength="500" rows="2"></textarea>
                                <label class="form-label">Website description</label><textarea class="form-control form-control-sm" name="description" rows="3"></textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Product Image</label>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <input type="file" class="form-control form-control-sm flex-grow-1" name="image"
                                        id="addImageInput" accept="image/*">
                                    <div class="text-center">
                                        <img id="addModalPreview" src="#" alt="Preview"
                                            style="width: 55px; height: 55px; object-fit: cover; display: none;"
                                            class="rounded border border-success shadow-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success btn-sm">Save Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickBrandModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light py-2">
                    <h6 class="modal-title fw-bold text-dark fs-13">➕ Add Quick Brand</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body fs-12 py-3">
                    <div id="brandAlert" class="alert alert-danger d-none py-1.5 fs-11"></div>
                    <div class="mb-3">
                        <label class="form-label text-dark mb-1 fw-semibold">Brand Name</label>
                        <input type="text" id="quickBrandName" class="form-control form-control-sm"
                            placeholder="e.g. Samsung, Sony">
                    </div>
                    <button type="button" id="saveQuickBrand" class="btn btn-sm btn-primary w-100 fw-bold">Save
                        Brand</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="quickUnitModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-light py-2">
                    <h6 class="modal-title fw-bold text-dark fs-13">➕ Add Quick Unit</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body fs-12 py-3">
                    <div id="unitAlert" class="alert alert-danger d-none py-1.5 fs-11"></div>
                    <div class="mb-2">
                        <label class="form-label text-dark mb-1 fw-semibold">Unit Name</label>
                        <input type="text" id="quickUnitName" class="form-control form-control-sm"
                            placeholder="e.g. Kilogram, Pieces">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark mb-1 fw-semibold">Short Name</label>
                        <input type="text" id="quickUnitShort" class="form-control form-control-sm"
                            placeholder="e.g. KG, PCS">
                    </div>
                    <button type="button" id="saveQuickUnit" class="btn btn-sm btn-primary w-100 fw-bold">Save
                        Unit</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const csrfToken = '{{ csrf_token() }}';

                // 1. ADD MODAL: LIVE PREVIEW
                const addImageInput = document.getElementById('addImageInput');
                if (addImageInput) {
                    addImageInput.addEventListener('change', function(e) {
                        const previewImg = document.getElementById('addModalPreview');
                        const file = e.target.files[0];

                        if (file) {
                            if (!file.type.startsWith('image/')) {
                                alert('Tafadhali chagua faili la picha pekee!');
                                this.value = '';
                                return;
                            }
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                previewImg.src = event.target.result;
                                previewImg.style.display = 'block';
                            }
                            reader.readAsDataURL(file);
                        } else {
                            previewImg.style.display = 'none';
                        }
                    });
                }

                // 2. EDIT MODAL: LIVE PREVIEW (Event Delegation - Inasoma popote)
                document.addEventListener('change', function(e) {
                    if (e.target && e.target.classList.contains('edit-image-input')) {
                        const inputField = e.target;
                        const productId = inputField.getAttribute('data-id');
                        const previewImg = document.getElementById(`edit_preview_${productId}`);
                        const placeholder = document.getElementById(`edit_placeholder_${productId}`);
                        const file = inputField.files[0];

                        if (file) {
                            if (!file.type.startsWith('image/')) {
                                alert('Tafadhali chagua faili la picha pekee!');
                                inputField.value = '';
                                return;
                            }
                            const reader = new FileReader();
                            reader.onload = function(event) {
                                if (previewImg) {
                                    previewImg.src = event.target.result;
                                    previewImg.style.display = 'block';
                                }
                                if (placeholder) placeholder.style.display = 'none';
                            }
                            reader.readAsDataURL(file);
                        } else {
                            if (previewImg) previewImg.style.display = 'none';
                            if (placeholder) placeholder.style.display = 'block';
                        }
                    }
                });

                // 3. QUICK BRAND STORE (AJAX)
                const saveQuickBrand = document.getElementById('saveQuickBrand');
                if (saveQuickBrand) {
                    saveQuickBrand.addEventListener('click', function() {
                        const nameInput = document.getElementById('quickBrandName');
                        const alertBox = document.getElementById('brandAlert');
                        alertBox.classList.add('d-none');

                        fetch("{{ route('api.brands.quick-store') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": csrfToken
                                },
                                body: JSON.stringify({
                                    name: nameInput.value
                                })
                            })
                            .then(res => res.json())
                            .then(res => {
                                if (res.success) {
                                    const select = document.getElementById('brandSelect');
                                    select.add(new Option(res.data.name, res.data.id, true, true));
                                    nameInput.value = '';
                                    const modalEl = document.getElementById('quickBrandModal');
                                    const modalInstance = bootstrap.Modal.getInstance(modalEl) ||
                                        new bootstrap.Modal(modalEl);
                                    modalInstance.hide();
                                } else {
                                    alertBox.textContent = res.message;
                                    alertBox.classList.remove('d-none');
                                }
                            }).catch(() => {
                                alertBox.textContent = 'Hitilafu imetokea wakati wa kuhifadhi chapa.';
                                alertBox.classList.remove('d-none');
                            });
                    });
                }

                // 4. QUICK UNIT STORE (AJAX)
                const saveQuickUnit = document.getElementById('saveQuickUnit');
                if (saveQuickUnit) {
                    saveQuickUnit.addEventListener('click', function() {
                        const nameInput = document.getElementById('quickUnitName');
                        const shortInput = document.getElementById('quickUnitShort');
                        const alertBox = document.getElementById('unitAlert');
                        alertBox.classList.add('d-none');

                        fetch("{{ route('api.units.quick-store') }}", {
                                method: "POST",
                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": csrfToken
                                },
                                body: JSON.stringify({
                                    name: nameInput.value,
                                    short_name: shortInput.value
                                })
                            })
                            .then(res => res.json())
                            .then(res => {
                                if (res.success) {
                                    const select = document.getElementById('unitSelect');
                                    select.add(new Option(`${res.data.name} (${res.data.short_name})`, res
                                        .data.id, true, true));
                                    nameInput.value = '';
                                    shortInput.value = '';
                                    const modalEl = document.getElementById('quickUnitModal');
                                    const modalInstance = bootstrap.Modal.getInstance(modalEl) ||
                                        new bootstrap.Modal(modalEl);
                                    modalInstance.hide();
                                } else {
                                    alertBox.textContent = res.message;
                                    alertBox.classList.remove('d-none');
                                }
                            }).catch(() => {
                                alertBox.textContent = 'Hitilafu imetokea wakati wa kuhifadhi kipimo.';
                                alertBox.classList.remove('d-none');
                            });
                    });
                }
            });
        </script>
    @endpush
@endsection
