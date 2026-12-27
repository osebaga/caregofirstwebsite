@extends('layouts.erp.master')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h3 class="fw-bold text-dark">Ankara Mpya ya Manunuzi</h3>
            <a href="{{ route('purchases.index') }}" class="btn btn-secondary btn-sm fw-semibold">Rudi Kwenye Orodha</a>
        </div>
    </div>

    <form action="{{ route('purchases.store') }}" method="POST">
        @csrf

        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">Namba ya Ankara</label>
                    <input type="text" name="purchase_no" value="{{ $purchase_no }}" class="form-control bg-light fw-bold" readonly required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">🏢 Muuzaji (Supplier)</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Chagua Supplier --</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold">📅 Tarehe</label>
                    <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" class="form-control" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-semibold text-primary">⚙️ Hali ya Ankara (Status)</label>
                    <select name="status" class="form-select border-primary fw-semibold" required>
                        <option value="DRAFT">Hifadhi kama DRAFT (Haiongezi Stoki)</option>
                        <option value="RECEIVED">Hifadhi kama RECEIVED (Inaingiza Mzigo Stoo)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white mb-4">
            <h5 class="fw-bold text-dark mb-3">Mchanganuo wa Bidhaa</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="items_table">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 25%;">Bidhaa</th>
                            <th style="width: 15%;">Brand (Chapa)</th>
                            <th style="width: 10%;">Unit</th>
                            <th style="width: 20%;">Ghala la Kupokelea</th>
                            <th style="width: 10%;">Idadi (Qty)</th>
                            <th style="width: 12%;">Bei ya Kununulia</th>
                            <th style="width: 15%;">Jumla</th>
                            <th style="width: 3%;">#</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="item-row">
                            <td>
                                <select name="items[0][product_id]" class="form-select product-select" required>
                                    <option value="">-- Chagua Bidhaa --</option>
                                    @foreach($products as $p)
                                        {{-- Hapa tunatengeneza mfumo wa JSON kwa ajili ya Brands zote za bidhaa hii --}}
                                        <option value="{{ $p->id }}"
                                                data-brands="{{ json_encode($p->brands->map(fn($b) => ['id' => $b->id, 'name' => $b->name])) }}"
                                                data-unit="{{ $p->unit->name ?? 'Pcs' }}">
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                {{-- Imebadilishwa kutoka input kuwa Select ili mtumiaji achague Brand moja kati ya nyingi za bidhaa --}}
                                <select name="items[0][brand_id]" class="form-select brand-select" required>
                                    <option value="">-- Chagua Brand --</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control bg-light unit-output" placeholder="Unit" readonly>
                            </td>
                            <td>
                                <select name="items[0][warehouse_id]" class="form-select" required>
                                    <option value="">-- Chagua Ghala --</option>
                                    @foreach($warehouses as $w)
                                        <option value="{{ $w->id }}">{{ $w->name }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td><input type="text" onkeypress="return /[0-9]/i.test(event.key)" name="items[0][quantity]" class="form-control qty-input" min="1" value="1" required></td>
                            <td><input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="items[0][buying_price]" class="form-control price-input" min="0" required></td>
                            <td><input type="text" class="form-control subtotal-output bg-light" value="0.00" readonly></td>
                            <td><button type="button" class="btn btn-outline-danger btn-sm remove-row-btn" disabled>✕</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-dark btn-sm fw-semibold" id="add_row_btn">➕ Ongeza Bidhaa</button>
        </div>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white h-100">
                    <label class="form-label fw-semibold">📝 Maelezo ya Ziada (Notes)</label>
                    <textarea name="notes" class="form-control" rows="5" placeholder="Maelezo mafupi..."></textarea>
                </div>
            </div>
            <div class="col-md-5 mb-4">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-dark fw-semibold">Jumla ya Bidhaa (Total):</span>
                        <span class="fw-bold"><span id="total_amount">0.00</span> TZS</span>
                    </div>

                    <div class="mb-2 row align-items-center">
                        <div class="col-6">
                            <span class="text-danger fw-semibold">➕ Kodi (Tax Rate %):</span>
                        </div>
                        <div class="col-6">
                            <div class="input-group input-group-sm">
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.1" id="tax_percentage_input" class="form-control text-end fw-bold" value="18.0">
                                <span class="input-group-text fw-bold">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-xs text-danger ps-3">
                        <span>Kiasi cha Kodi (Tax Amount):</span>
                        <span>+ <span id="tax_amount_calculated">0.00</span> TZS</span>
                    </div>

                    <input type="hidden" name="tax" id="tax_hidden_input" value="0.00">

                    <div class="mb-3 row align-items-center">
                        <div class="col-6"><span class="text-success fw-semibold">Punguzo (Discount):</span></div>
                        <div class="col-6"><input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="discount" id="discount_input" class="form-control form-control-sm text-end fw-bold" value="0.00"></div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5 fw-bold text-dark">Jumla Kuu (Grand Total):</span>
                        <span class="fs-4 fw-bold text-primary"><span id="grand_total">0.00</span> TZS</span>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2 shadow-sm">Hifadhi Ankara ya Manunuzi</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tableBody = document.querySelector('#items_table tbody');
        const addRowBtn = document.getElementById('add_row_btn');
        const totalAmountSpan = document.getElementById('total_amount');
        const grandTotalSpan = document.getElementById('grand_total');

        const taxPercentageInput = document.getElementById('tax_percentage_input');
        const taxAmountCalculatedSpan = document.getElementById('tax_amount_calculated');
        const taxHiddenInput = document.getElementById('tax_hidden_input');

        const discountInput = document.getElementById('discount_input');
        let rowIndex = 1;

        // MANTIKI MPYA: Kazi ya kujaza chapa (Brands) zote husika kwenye Select Dropdown
        function updateRowProductDetails(row) {
            const productSelect = row.querySelector('.product-select');
            const selectedOption = productSelect.options[productSelect.selectedIndex];

            const brandSelect = row.querySelector('.brand-select');
            const unitOutput = row.querySelector('.unit-output');

            // Safisha select ya brand kwanza
            brandSelect.innerHTML = '<option value="">-- Chagua Brand --</option>';

            if (selectedOption && selectedOption.value !== "") {
                // 1. Weka Unit
                unitOutput.value = selectedOption.getAttribute('data-unit') || 'Pcs';

                // 2. Vuta na ubadilishe maandishi ya JSON kuwa Array ya JavaScript Objects
                try {
                    const brandsData = JSON.parse(selectedOption.getAttribute('data-brands')) || [];

                    if (brandsData.length > 0) {
                        brandsData.forEach(brand => {
                            const opt = document.createElement('option');
                            opt.value = brand.id;
                            opt.textContent = brand.name;
                            brandSelect.appendChild(opt);
                        });

                        // Kama ina Brand moja tu, ichaguliwe kiotomatiki
                        if (brandsData.length === 1) {
                            brandSelect.selectedIndex = 1;
                        }
                    } else {
                        brandSelect.innerHTML = '<option value="">N/A (Haina Brand)</option>';
                    }
                } catch (e) {
                    console.error("Error parsing brands JSON:", e);
                }
            } else {
                unitOutput.value = '';
            }
        }

        function calculateTotals() {
            let totalAmount = 0;
            const rows = tableBody.querySelectorAll('.item-row');

            rows.forEach(row => {
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const price = parseFloat(row.querySelector('.price-input').value) || 0;
                const subtotal = qty * price;

                row.querySelector('.subtotal-output').value = subtotal.toFixed(2);
                totalAmount += subtotal;
            });

            const taxPercentage = parseFloat(taxPercentageInput.value) || 0;
            const calculatedTaxAmount = (totalAmount * taxPercentage) / 100;

            taxAmountCalculatedSpan.textContent = calculatedTaxAmount.toFixed(2);
            taxHiddenInput.value = calculatedTaxAmount.toFixed(2);

            const discount = parseFloat(discountInput.value) || 0;
            const grandTotal = (totalAmount + calculatedTaxAmount) - discount;

            totalAmountSpan.textContent = totalAmount.toFixed(2);
            grandTotalSpan.textContent = grandTotal.toFixed(2);
        }

        // Kusikiliza pale bidhaa inapobadilishwa kwenye safu yoyote
        tableBody.addEventListener('change', function (e) {
            if (e.target.classList.contains('product-select')) {
                const row = e.target.closest('.item-row');
                updateRowProductDetails(row);
            }
        });

        // Kazi ya kuongeza mstari mpya
        addRowBtn.addEventListener('click', function () {
            const firstRow = tableBody.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            // Rekebisha majina ya vigezo kulingana na index mpya
            newRow.querySelector('select.product-select').setAttribute('name', `items[${rowIndex}][product_id]`);
            newRow.querySelector('select.brand-select').setAttribute('name', `items[${rowIndex}][brand_id]`);
            newRow.querySelector('select[name^="items[0][warehouse_id]"]').setAttribute('name', `items[${rowIndex}][warehouse_id]`);
            newRow.querySelector('input[name^="items[0][quantity]"]').setAttribute('name', `items[${rowIndex}][quantity]`);
            newRow.querySelector('input[name^="items[0][buying_price]"]').setAttribute('name', `items[${rowIndex}][buying_price]`);

            // Safisha chaguo kwenye mstari mpya
            newRow.querySelector('.product-select').selectedIndex = 0;
            newRow.querySelector('.brand-select').innerHTML = '<option value="">-- Chagua Brand --</option>';
            newRow.querySelectorAll('select')[2].selectedIndex = 0; // Warehouse
            newRow.querySelector('.unit-output').value = '';
            newRow.querySelector('.qty-input').value = 1;
            newRow.querySelector('.price-input').value = '';
            newRow.querySelector('.subtotal-output').value = '0.00';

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
