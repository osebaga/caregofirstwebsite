@extends('layouts.erp.master')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="fw-bold text-dark mb-1">Rekodi Mauzo Mapya (New Sale)</h4>
                <p class="text-dark fs-13 mb-0">Tengeneza ankara ya mauzo na upunguze stoki ghalani kiotomatiki.</p>
            </div>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm fw-semibold px-3">
                Rudi Kwenye Orodha
            </a>
        </div>
    </div>

    {{-- Sehemu ya kuonyesha ujumbe wa makosa ya stoki au database --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex">
                <div class="me-2">⚠️</div>
                <div>
                    <strong class="alert-heading">Hitilafu ya Stoki!</strong>
                    <p class="mb-0 fs-13 text-danger-emphasis">{{ session('error') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('sales.store') }}" method="POST">
        @csrf

        {{-- TAARIFA KUU ZA ANKARA --}}
        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-dark fs-13">Namba ya Ankara (Invoice No)</label>
                    <input type="text" name="sale_no" value="{{ $sale_no }}" class="form-control bg-light fw-bold border-dashed text-primary" readonly required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-dark fs-13">Mteja (Customer)</label>
                    <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
                        <option value="">-- Chagua Mteja --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-dark fs-13">Tarehe ya Mauzo</label>
                    <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" class="form-control" required>
                </div>

                {{-- SEHEMU YA STATUS ILIYOBORESHWA --}}
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-dark fs-13">Hali ya Mauzo (Sale Status)</label>
                    <select name="status" class="form-select border-primary fw-bold text-primary" required>
                        <option value="COMPLETED" {{ old('status') == 'COMPLETED' ? 'selected' : '' }}>
                            COMPLETED (Punguza Mzigo)
                        </option>
                        <option value="DRAFT" {{ old('status') == 'DRAFT' ? 'selected' : '' }}>
                            DRAFT (Hifadhi Tu)
                        </option>
                    </select>
                    <small class="text-dark fs-11 mt-1 d-block">
                        * **COMPLETED**: Inakata stoki kuu na ya ghala papo hapo.
                    </small>
                </div>
            </div>
        </div>

        {{-- JEDWALI LA BIDHAA --}}
        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
            <h5 class="fw-bold text-dark mb-3 fs-15">Mchanganuo wa Bidhaa Zilizouzwa</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="sales_table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 35%;">Bidhaa (Product)</th>
                            <th style="width: 25%;">Ghala la Kutolea (Source Warehouse)</th>
                            <th style="width: 12%;">Idadi (Qty)</th>
                            <th style="width: 13%;">Bei ya Kuuzia (Price)</th>
                            <th style="width: 12%;">Jumla (Subtotal)</th>
                            <th style="width: 3%;" class="text-center">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td>
                                <select name="items[0][product_id]" class="form-select select-product" required>
                                    <option value="">-- Chagua Bidhaa --</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" data-price="{{ $p->selling_price ?? 0 }}">
                                            {{ $p->name }} (Inapatikana: {{ $p->stock_quantity ?? 0 }} Pcs)
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select name="items[0][warehouse_id]" class="form-select select-warehouse" required>
                                    <option value="">-- Chagua Ghala --</option>
                                    @foreach($warehouses as $w)
                                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" name="items[0][quantity]" class="form-control qty-input text-center fw-semibold" min="1" value="1" required>
                            </td>
                            <td>
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)"  step="0.01" name="items[0][selling_price]" class="form-control price-input text-end fw-semibold bg-light" min="0" placeholder="0.00" readonly required>
                            </td>
                            <td>
                                <input type="text" class="form-control subtotal-output bg-light text-end fw-bold text-dark" value="0.00" readonly>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" disabled>✕</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button type="button" class="btn btn-dark btn-sm fw-semibold px-3" id="add_row_btn">
                    Ongeza Mstari Mpya (Add Item)
                </button>
            </div>
        </div>

        {{-- SEHEMU YA MAELEZO NA HESABU ZA CHINI --}}
        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white h-100">
                    <label class="form-label fw-semibold text-dark fs-13">Maelezo ya Ziada (Sale Notes)</label>
                    <textarea name="notes" class="form-control border-light-subtle" rows="6" placeholder="Andika maelezo yoyote muhimu hapa (mfano: namba ya muamala, masharti ya malipo n.k)...">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white border-top border-3 border-primary">
                    <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-light">
                        <span class="text-dark fw-semibold fs-13">Jumla ya Bidhaa (Subtotal):</span>
                        <span class="fw-bold text-dark"><span id="total_amount">0.00</span> TZS</span>
                    </div>

                    <div class="mb-2 row align-items-center">
                        <div class="col-6">
                            <span class="text-danger fw-semibold fs-13">Kodi ya Serikali (VAT %):</span>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.1" id="tax_percentage_input" class="form-control text-end fw-bold text-danger" value="18.0">
                                <span class="input-group-text bg-danger-subtle text-danger fw-bold">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-xs text-danger ps-2 pb-2 border-bottom border-light">
                        <span class="fs-12 text-dark">Kiasi cha Kodi kilichopo:</span>
                        <span class="fw-semibold fs-12">+ <span id="tax_amount_calculated">0.00</span> TZS</span>
                    </div>

                    <input type="hidden" name="tax" id="tax_hidden_input" value="0.00">

                    <div class="mb-3 row align-items-center">
                        <div class="col-6">
                            <span class="text-success fw-semibold fs-13">Punguzo la Bei (Discount):</span>
                        </div>
                        <div class="col-6">
                            <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="discount" id="discount_input" class="form-control form-control-sm text-end fw-bold text-success" value="0.00">
                        </div>
                    </div>

                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-14 fw-bold text-dark">Jumla Kuu (Grand Total):</span>
                            <span class="fs-4 fw-bold text-primary"><span id="grand_total">0.00</span> TZS</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2.5 shadow-sm fs-14" id="submit_sale_btn">
                        Hifadhi na Ukamilishe Mauzo
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- JAVASCRIPT CODES --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#sales_table tbody');
        const addRowBtn = document.getElementById('add_row_btn');
        const totalAmountSpan = document.getElementById('total_amount');
        const grandTotalSpan = document.getElementById('grand_total');

        const taxPercentageInput = document.getElementById('tax_percentage_input');
        const taxAmountCalculatedSpan = document.getElementById('tax_amount_calculated');
        const taxHiddenInput = document.getElementById('tax_hidden_input');

        const discountInput = document.getElementById('discount_input');
        let rowIndex = 1;

        function calculateTotals() {
            let totalAmount = 0;
            const rows = tableBody.querySelectorAll('.item-row');

            rows.forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const subtotal = qty * price;

                row.querySelector('.subtotal-output').value = subtotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                totalAmount += subtotal;
            });

            const taxPercentage = parseFloat(taxPercentageInput.value) || 0;
            const calculatedTaxAmount = (totalAmount * taxPercentage) / 100;

            taxAmountCalculatedSpan.textContent = calculatedTaxAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            taxHiddenInput.value = calculatedTaxAmount.toFixed(2);

            const discount = parseFloat(discountInput.value) || 0;
            const grandTotal = (totalAmount + calculatedTaxAmount) - discount;

            totalAmountSpan.textContent = totalAmount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            grandTotalSpan.textContent = grandTotal.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        // Kusikiliza mabadiliko ya kuchagua bidhaa
        tableBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('select-product')) {
                const row = e.target.closest('.item-row');
                const selectedOption = e.target.options[e.target.selectedIndex];
                const price = selectedOption.getAttribute('data-price') || 0;

                const priceInput = row.querySelector('.price-input');
                priceInput.value = parseFloat(price).toFixed(2);

                calculateTotals();
            }
        });

        // Kazi ya kuongeza mstari mpya (HAPA NDIO PALEPOREKREBISHWA)
        addRowBtn.addEventListener('click', function () {
            const firstRow = tableBody.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            // NJIA MPYA YA KUBADILISHA MAJINA: Inatafuta kila input kwa usahihi kabisa bila kurukia ingine
            newRow.querySelector('[name$="[product_id]"]').setAttribute('name', `items[${rowIndex}][product_id]`);
            newRow.querySelector('[name$="[warehouse_id]"]').setAttribute('name', `items[${rowIndex}][warehouse_id]`);
            newRow.querySelector('[name$="[quantity]"]').setAttribute('name', `items[${rowIndex}][quantity]`);
            newRow.querySelector('[name$="[selling_price]"]').setAttribute('name', `items[${rowIndex}][selling_price]`);

            // Safisha thamani zote za mstari mpya
            newRow.querySelector('.select-product').selectedIndex = 0;
            newRow.querySelector('.select-warehouse').selectedIndex = 0;
            newRow.querySelector('.qty-input').value = 1;
            newRow.querySelector('.price-input').value = '';
            newRow.querySelector('.subtotal-output').value = '0.00';

            // Ruhusu kufuta mstari huu mpya
            newRow.querySelector('.remove-row-btn').removeAttribute('disabled');

            tableBody.appendChild(newRow);
            rowIndex++;
            calculateTotals();
        });

        tableBody.addEventListener('input', calculateTotals);
        taxPercentageInput.addEventListener('input', calculateTotals);
        discountInput.addEventListener('input', calculateTotals);

        tableBody.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-row-btn')) {
                e.target.closest('.item-row').remove();
                calculateTotals();
            }
        });
    });
</script>
@endsection
