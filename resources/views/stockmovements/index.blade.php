@extends('layouts.erp.master')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <h2 class="h3 fw-bold text-dark">Stock Management (Usimamizi wa Stoki na Maghala)</h2>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn btn-success fw-semibold" data-bs-toggle="modal" data-bs-target="#addModal">
                    ⇄ Register Stock (Rekodi Bidhaa ghalani [Ingiza/Toa Mzigo])
                </button>
            </div>
        </div>

        {{-- Sehemu ya kuonyesha ujumbe wa mafanikio au hitilafu kutoka kwenye seva --}}
        @if (session()->has('message'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <strong>Safi!</strong> {{ session('message') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">Products information (Hali ya Bidhaa Ghalani)</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-dark">
                                <tr>
                                    <th>SKU</th>
                                    <th>Jina la Bidhaa</th>
                                    <th>Stoki kwa Kila Ghala</th>
                                    <th class="text-center">Jumla Kuu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td><code class="text-dark fw-bold">{{ $product->sku }}</code></td>
                                        <td>
                                            <div class="fw-bold text-gray-900">{{ $product->name }}</div>
                                            <small
                                                class="text-dark">{{ $product->category->name ?? 'Haina Jamii' }}</small>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column gap-1">
                                                @forelse($product->warehouses as $wh)
                                                    <span class="text-sm">
                                                        📍 <strong>{{ $wh->name }}:</strong>
                                                        <span class="badge bg-secondary">{{ $wh->pivot->stock }} pcs</span>
                                                    </span>
                                                @empty
                                                    <span class="text-xs text-danger">⚠️ Haipo kwenye ghala lolote kwa
                                                        sasa</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge py-2 px-3 fs-6 {{ $product->total_stock <= $product->reorder_level ? 'bg-danger' : 'bg-success' }}">
                                                {{ $product->total_stock }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark">Stock History (Historia ya Miamala Ghalani)</h5>
                    <div class="list-group list-group-flush" style="max-height: 550px; overflow-y: auto;">
                        @forelse($transactions as $trans)
                            <div class="list-group-item px-0 py-3">
                                <div class="d-flex w-100 justify-content-between align-items-center">
                                    <h6 class="mb-1 fw-bold text-dark">{{ $trans->product->name }}</h6>

                                    {{-- Rangi na muonekano wa beji kulingana na aina ya muamala --}}
                                    @if ($trans->type == 'IN')
                                        <span class="badge bg-success text-white text-xs">+ In</span>
                                    @elseif($trans->type == 'OUT')
                                        <span class="badge bg-danger text-white text-xs">- Out</span>
                                    @elseif($trans->type == 'TRANSFER OUT' && $trans->to_warehouse_id)
                                        <span class="badge bg-success text-dark text-xs">⇄ Transfer In</span>
                                    @else
                                        <span class="badge bg-info text-dark text-xs">⚙ Adjust</span>
                                    @endif
                                </div>
                                <p class="mb-1 text-dark text-sm">
                                    Idadi: <strong>{{ $trans->quantity }} pcs</strong> <br>

                                    {{-- Kama ni TRANSFER, inaonyesha duka lilikotoka na lilikokwenda --}}
                                    @if ($trans->type == 'TRANSFER OUT' && $trans->to_warehouse_id)
                                        Kutoka: <span class="text-dark fw-bold">📍 {{ $trans->warehouse->name }}</span>
                                        <br>
                                        Kwenda: <span class="text-success fw-bold">🎯
                                            {{ \App\Models\Warehouse::find($trans->to_warehouse_id)->name ?? 'Ghala Lengwa' }}</span>
                                    @else
                                        Ghala: <span class="text-primary fw-semibold">📍
                                            {{ $trans->warehouse->name }}</span>
                                    @endif
                                    <br>
                                    Rejea: {{ $trans->reference_no ?? 'N/A' }}
                                </p>
                                <small class="text-dark d-block">{{ $trans->created_at->diffForHumans() }}</small>
                            </div>
                        @empty
                            <p class="text-dark text-center py-4">Hakuna miamala iliyorekodiwa bado.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal ya kuingiza/kutoa/kuhamisha mzigo --}}
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('stock.update') }}" method="POST" class="modal-content border-0 shadow">
                @csrf
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold">Rekodi Mabadiliko ya Stoki</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    {{-- 1. GHALA LA CHANZO --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-primary" id="warehouse_label">📍 Chagua Ghala
                            Husika</label>
                        <select name="warehouse_id" id="warehouse_select" class="form-select border-primary" required>
                            <option value="">-- Chagua Ghala Linalohusika --</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}
                                    ({{ $wh->location ?? 'Haina eneo' }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 2. CHAGUA KITENDO (Aina ya muamala) --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kitendo (Action)</label>
                        <select name="type" id="transaction_type" class="form-select" required>
                            <option value="IN">Ingiza Mzigo kwenye Ghala (Stock IN)</option>
                            <option value="OUT">Toa Mzigo kutoka kwenye Ghala (Stock OUT)</option>
                            <option value="TRANSFER OUT">Hamisha kwenda Dukani / Ghala lingine (Stock TRANSFER OUT)</option>

                        </select>
                    </div>

                    {{-- 3. GHALA LINALOPOKEA (Hili linaonekana tu ikiwa aina ya muamala ni TRANSFER) --}}
                    <div class="mb-3 d-none" id="target_warehouse_div">
                        <label class="form-label fw-semibold text-success">🎯 Chagua Duka/Ghala Linalopokea Mzigo</label>
                        <select name="to_warehouse_id" id="to_warehouse_select" class="form-select border-success">
                            <option value="">-- Chagua Ghala au Duka la Lengo --</option>
                            @foreach ($warehouses as $wh)
                                <option value="{{ $wh->id }}">{{ $wh->name }}
                                    ({{ $wh->location ?? 'Haina eneo' }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 4. CHAGUA BIDHAA --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chagua Bidhaa</label>
                        <select name="product_id" id="product_select" class="form-select" required>
                            <option value="">-- Chagua Bidhaa --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    data-stocks="{{ json_encode($product->warehouses->pluck('pivot.stock', 'id')) }}">
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- 5. IDADI YA VIPANDE --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Idadi ya Vipande (Quantity)</label>
                        <input type="text" onkeypress="return /[0-9]/i.test(event.key)" name="quantity" id="quantity_input" class="form-control" min="1"
                            required placeholder="Mfano: 100">
                        <div id="quantity-error" class="text-danger fw-bold mt-1 d-none" style="font-size: 0.85rem;">
                        </div>
                    </div>

                    {{-- 6. REJEA --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Stock Reference Number (Rejea)</label>
                    <input type="text" name="reference_no" value="{{ $reference_no }}" class="form-control bg-light fw-bold border-dashed text-primary" readonly>

                    </div>

                    {{-- 7. MAELEZO --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Maelezo (Notes)</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Andika maelezo mafupi...Mfano: Mauzo duka kuu"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Funga</button>
                    <button type="submit" id="submit_btn" class="btn btn-primary fw-semibold px-4">Hifadhi na
                        Usasishe</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const warehouseSelect = document.getElementById('warehouse_select');
            const toWarehouseSelect = document.getElementById('to_warehouse_select');
            const targetWarehouseDiv = document.getElementById('target_warehouse_div');
            const warehouseLabel = document.getElementById('warehouse_label');
            const productSelect = document.getElementById('product_select');
            const transactionType = document.getElementById('transaction_type');
            const quantityInput = document.getElementById('quantity_input');
            const errorDiv = document.getElementById('quantity-error');
            const submitBtn = document.getElementById('submit_btn');

            function checkStockAvailability() {
                // Rudisha muonekano wa kawaida kwanza
                errorDiv.classList.add('d-none');
                quantityInput.classList.remove('is-invalid');
                submitBtn.disabled = false;

                // Ficha au onyesha chombo cha kuchagua duka linalopokea mzigo
                if (transactionType.value === 'TRANSFER OUT') {
                    targetWarehouseDiv.classList.remove('d-none');
                    toWarehouseSelect.required = true;
                    warehouseLabel.textContent = "📍 Chagua Ghala Unakotolea Mzigo (Source)";
                } else {
                    targetWarehouseDiv.classList.add('d-none');
                    toWarehouseSelect.required = false;
                    toWarehouseSelect.value = ""; // Safisha duka la lengo
                    warehouseLabel.textContent = "📍 Chagua Ghala Husika";
                }

                // Kama muamala sio wa OUT wala TRANSFER, usifanye uhakiki wa upungufu wa stoki
                if (transactionType.value !== 'OUT' && transactionType.value !== 'TRANSFER OUT') return;

                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const warehouseId = warehouseSelect.value;
                const enteredQuantity = parseInt(quantityInput.value) || 0;

                if (!warehouseId || !selectedOption.value || enteredQuantity <= 0) return;

                // Soma mchanganuo wa stoki ya maghala yote ya bidhaa hii kutoka kwenye data attribute
                const stocksData = JSON.parse(selectedOption.getAttribute('data-stocks') || '{}');

                // Pata stoki iliyopo kwenye ghala lililochaguliwa kwa sasa (kama haipo chukua 0)
                const availableStock = parseInt(stocksData[warehouseId]) || 0;

                // Kama kiasi kilichoingizwa ni kikubwa kuliko stoki iliyopo ghalani unakotolea mzigo
                if (enteredQuantity > availableStock) {
                    let actionText = transactionType.value === 'TRANSFER OUT' ? 'kuhamisha' : 'kutoa';
                    errorDiv.textContent =
                        `⚠️ Hitilafu: Huwezi ${actionText} mzigo zaidi ya kiasi kilichoingizwa Ghalani! Kiasi kilichopo kwenye Ghala hili ni vipande ${availableStock}.`;
                    errorDiv.classList.remove('d-none');
                    quantityInput.classList.add('is-invalid');

                    // Zuia kitufe cha kutuma fomu (Submit Button)
                    submitBtn.disabled = true;
                }

                // Zuia uhamishaji kwenda kwenye ghala lile lile la chanzo
                if (transactionType.value === 'TRANSFER OUT' && warehouseId === toWarehouseSelect.value) {
                    errorDiv.textContent =
                        `⚠️ Hitilafu: Huwezi kuhamisha mzigo kwenda kwenye ghala lile lile unalotolea mzigo!`;
                    errorDiv.classList.remove('d-none');
                    submitBtn.disabled = true;
                }
            }

            // Sikiliza mabadiliko ya mtumiaji kwenye fomu
            quantityInput.addEventListener('input', checkStockAvailability);
            warehouseSelect.addEventListener('change', checkStockAvailability);
            toWarehouseSelect.addEventListener('change', checkStockAvailability);
            productSelect.addEventListener('change', checkStockAvailability);
            transactionType.addEventListener('change', checkStockAvailability);
        });
    </script>
@endsection
