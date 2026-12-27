@extends('layouts.erp.master')

@section('content')
    <div class="container-fluid px-2">
        <div class="row g-3">

            {{-- UPANDE WA KUSHOTO: ORODHA YA BIDHAA (PRODUCT GRID - SMALLER CARDS) --}}
            @if (count($products) > 0)
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-dark mb-0">🛒 Product Lists(Orodha ya Bidhaa)</h6>
                        <input type="text" id="search_product" class="form-control form-control-sm w-50"
                            placeholder="Search product...Tafuta bidhaa kwa jina...">
                    </div>

                    {{-- Bidhaa Grid --}}
                    <div class="row row-cols-7 row-cols-sm-7 g-2 overflow-auto" style="max-height: 600px;"
                        id="product_grid">
                        @foreach ($products as $product)
                            <div class="col product-card" data-name="{{ strtolower($product->name) }}">
                                <div class="card h-100 border-light shadow-sm btn text-start p-1 position-relative add-to-cart-btn"
                                    data-id="{{ $product->id }}" data-name="{{ $product->name }}"
                                    data-price="{{ $product->selling_price }}" data-stock="{{ $product->stock_quantity }}">

                                    <span class="position-absolute top-0 end-0 badge bg-primary-subtle text-primary m-1"
                                        style="font-size: 10px; padding: 2px 4px; z-index: 5;">
                                        {{ $product->stock_quantity }}
                                    </span>

                                    <div class="position-relative text-center bg-light rounded-2 overflow-hidden mb-1"
                                        style="height:100px;">

                                        {{-- Product Image --}}
                                        @if ($product->image && file_exists(public_path('uploads/products/' . $product->image)))
                                            <img src="{{ asset('uploads/products/' . $product->image) }}"
                                                alt="{{ $product->name }}"
                                                class="position-absolute top-50 start-50 translate-middle img-fluid"
                                                style="max-height:90%; object-fit:contain; z-index:1;">
                                        @else
                                            <i class="iconoir-box position-absolute top-50 start-50 translate-middle fs-32 text-dark opacity-50"
                                                style="z-index:1;"></i>
                                        @endif

                                        {{-- Selling Price --}}

                                        <div class="position-absolute top-0 start-0 h-100 d-flex align-items-center justify-content-center bg-success text-white fw-bold"
                                            style="width:28px; writing-mode:vertical-rl; transform:rotate(180deg); z-index:10; font-size:10px;">
                                            {{ number_format($product->selling_price, 0) }} TZS
                                        </div>
                                    </div>


                                    <div class="card-body p-1">
                                        <div class="d-flex justify-content-between align-items-center gap-1">
                                            <h6 class="fw-bold text-dark mb-0 text-truncate"
                                                style="font-size: 11px; max-width: 65%;" title="{{ $product->name }}">
                                                {{ $product->name }}
                                            </h6>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white mb-3">
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <h6 class="fw-bold text-danger mb-0">Hakuna bidhaa dukani. Tafadhali ongeza bidhaa kutoka Ghala kuu(Main Stock) bofya Stock Management sasa kuongeza bidhaa(products).</h6>
                        </div>
                    </div>
                </div>
            @endif

            {{-- UPANDE WA KULIA: KIKAPU NA MALIPO (CART & CHECKOUT) --}}
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white border-top border-3 border-primary h-100">
                    <h5 class="fw-bold text-dark mb-3 fs-15 border-bottom pb-2">📋 Rukwama ya Mauzo (Cart)</h5>

                    {{-- Uchaguzi wa Mteja na Ghala --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fs-12 fw-semibold text-dark mb-1">👤 Mteja</label>
                            <select id="pos_customer_id" class="form-select form-select-sm" required>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fs-12 fw-semibold text-dark mb-1">🏪 Ghala la Kutolea</label>
                            <select id="pos_warehouse_id" class="form-select form-select-sm" required>
                                <option value="">-- Chagua Ghala --</option>
                                @foreach ($warehouses as $w)
                                    <option value="{{ $w->id }}">{{ $w->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Orodha ya Bidhaa zilizopo kwenye Kikapu --}}
                    <div class="table-responsive mb-3 overflow-auto" style="max-height: 250px;">
                        <table class="table table-sm align-middle border" id="cart_table">
                            <thead class="table-light fs-11 text-uppercase">
                                <tr>
                                    <th style="width: 45%;">Bidhaa</th>
                                    <th style="width: 25%;" class="text-center">Idadi</th>
                                    <th style="width: 20%;" class="text-end">Jumla</th>
                                    <th style="width: 10%;" class="text-center">#</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr id="empty_cart_row">
                                    <td colspan="4" class="text-center py-4 text-dark fs-13">Kikapu kiko wazi. Bonyeza
                                        bidhaa kushoto kuongeza.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Michanganuo wa Hesabu za Chini --}}
                    <div class="p-3 bg-light rounded-3 mb-3 fs-13">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-dark">Jumla (Subtotal):</span>
                            <span class="fw-bold text-dark"><span id="pos_subtotal">0.00</span> TZS</span>
                        </div>
                        {{-- SEHEMU MPYA: Inaruhusu kuandika Kodi (Tax %) kwa mkono --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-dark">Kodi (Tax %):</span>
                            <div class="input-group input-group-sm w-25">
                                <input type="text" onkeypress="return /[0-9]/i.test(event.key)" id="pos_tax_input" class="form-control text-end fw-bold text-danger"
                                    value="0" min="0" step="0.1">
                                <span class="input-group-text bg-danger-subtle text-danger fw-bold"
                                    style="font-size: 11px;">%</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-danger-emphasis ps-2 fs-12">
                            <span>Kiasi cha Kodi:</span>
                            <span>+ <span id="pos_tax_amount">0.00</span> TZS</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-dark">Punguzo (Discount):</span>
                            <input type="text" id="pos_discount_input" onkeypress="return /[0-9]/i.test(event.key)"
                                class="form-control form-control-sm w-25 text-end fw-bold text-success" value="0"
                                min="0">
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark fs-14">Jumla Kuu (Grand Total):</span>
                            <span class="fw-bold text-primary fs-5"><span id="pos_grand_total">0.00</span> TZS</span>
                        </div>
                    </div>

                    {{-- Kitufe cha kulipia muamala --}}
                    <button type="button" class="btn btn-primary w-100 fw-bold py-2.5 shadow-sm" id="submit_pos_btn">
                        Kamilisha Malipo (Pay Now)
                    </button>
                </div>
            </div>

        </div>
    </div>

    {{-- AJAX NA JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productGrid = document.getElementById('product_grid');
            const cartTableBody = document.querySelector('#cart_table tbody');
            const emptyCartRow = document.getElementById('empty_cart_row');
            const posSubtotalSpan = document.getElementById('pos_subtotal');
            const posTaxAmountSpan = document.getElementById('pos_tax_amount');
            const posGrandTotalSpan = document.getElementById('pos_grand_total');

            const taxInput = document.getElementById('pos_tax_input');
            const discountInput = document.getElementById('pos_discount_input');
            const searchInput = document.getElementById('search_product');
            const submitPosBtn = document.getElementById('submit_pos_btn');

            let cart = {};

            // 1. Tafuta Bidhaa kwa Haraka kwenye Grid (Live Filter)
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase();
                document.querySelectorAll('.product-card').forEach(card => {
                    const name = card.getAttribute('data-name');
                    if (name.includes(query)) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });

            // 2. Hesabu upya gharama za kikapu na kuangalia vizuizi vya stoki
            function updatePosTotals() {
                let subtotal = 0;
                let stockErrorFound = false; // Kigezo cha kuangalia kama kuna kosa la stoki
                const keys = Object.keys(cart);

                if (keys.length === 0) {
                    emptyCartRow.style.display = 'table-row';
                    posSubtotalSpan.textContent = '0.00';
                    posTaxAmountSpan.textContent = '0.00';
                    posGrandTotalSpan.textContent = '0.00';
                    submitPosBtn.disabled = false;
                    return;
                }

                emptyCartRow.style.display = 'none';

                keys.forEach(id => {
                    const item = cart[id];
                    subtotal += item.price * item.quantity;

                    // MAREKEBISHO: Tafuta kadi ya input na eneo la ujumbe wa onyo chini yake
                    const inputField = document.querySelector(`.change-qty-input[data-id="${id}"]`);
                    if (inputField) {
                        const alertDiv = document.getElementById(`alert-stock-${id}`);

                        // Kama idadi iliyoandikwa ni kubwa kuliko stoki iliyopo
                        if (item.quantity > item.maxStock) {
                            stockErrorFound = true;
                            inputField.classList.add('is-invalid'); // Weka mstari mwekundu kwenye input box
                            alertDiv.textContent = `⚠️ Zipo ${item.maxStock} pekee!`;
                            alertDiv.style.display = 'block'; // Onyesha ujumbe chini ya input
                        } else {
                            inputField.classList.remove('is-invalid');
                            alertDiv.style.display = 'none'; // Ficha ujumbe stoki ikitosha
                        }
                    }
                });

                // Kama kuna kosa lolote la stoki, funga kitufe cha kulipia (Disable payment button)
                if (stockErrorFound) {
                    submitPosBtn.disabled = true;
                    submitPosBtn.classList.add('btn-secondary');
                    submitPosBtn.classList.remove('btn-primary');
                } else {
                    submitPosBtn.disabled = false;
                    submitPosBtn.classList.add('btn-primary');
                    submitPosBtn.classList.remove('btn-secondary');
                }

                // Piga hesabu za kodi mpya iliyoandikwa kwa mkono na jumla kuu
                let taxPercentage = parseFloat(taxInput.value) || 0;
                let calculatedTax = (subtotal * taxPercentage) / 100;
                let discount = parseFloat(discountInput.value) || 0;
                let grandTotal = (subtotal + calculatedTax) - discount;

                posSubtotalSpan.textContent = subtotal.toLocaleString('en-US', {
                    minimumFractionDigits: 2
                });
                posTaxAmountSpan.textContent = calculatedTax.toLocaleString('en-US', {
                    minimumFractionDigits: 2
                });
                posGrandTotalSpan.textContent = grandTotal.toLocaleString('en-US', {
                    minimumFractionDigits: 2
                });
            }

            // 3. Render upya jedwali la kikapu (Render Cart Table UI)
            function renderCart() {
                document.querySelectorAll('.cart-item-row').forEach(row => row.remove());

                Object.keys(cart).forEach(id => {
                    const item = cart[id];
                    const tr = document.createElement('tr');
                    tr.className = 'cart-item-row';
                    // Nimeongeza <div id="alert-stock-${id}"> chini kabisa ya input ya idadi (Quantity)
                    tr.innerHTML = `
                    <td class="fs-12 fw-semibold text-dark text-wrap">${item.name}</td>
                    <td>
                        <input type="number" class="form-control form-control-sm text-center change-qty-input" data-id="${id}" min="1" value="${item.quantity}">
                        <div id="alert-stock-${id}" class="text-danger fw-bold mt-1" style="font-size: 11px; display: none;"></div>
                    </td>
                    <td class="text-end fw-bold text-dark fs-12">${(item.price * item.quantity).toLocaleString('en-US', { minimumFractionDigits: 2 })}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-link text-danger p-0 remove-cart-item" data-id="${id}">✕</button>
                    </td>
                `;
                    cartTableBody.appendChild(tr);
                });

                updatePosTotals();
            }

            // 4. Ongeza Bidhaa Kwenye Kikapu pindi inapobonyezwa
            productGrid.addEventListener('click', function(e) {
                const btn = e.target.closest('.add-to-cart-btn');
                if (!btn) return;

                const id = btn.getAttribute('data-id');
                const name = btn.getAttribute('data-name');
                const price = parseFloat(btn.getAttribute('data-price'));
                const maxStock = parseInt(btn.getAttribute('data-stock')) || 0;

                if (cart[id]) {
                    cart[id].quantity += 1;
                } else {
                    // Tunahifadhi pia maxStock ili kulinganisha baadae wakati wa kuandika idadi
                    cart[id] = {
                        name: name,
                        price: price,
                        quantity: 1,
                        maxStock: maxStock
                    };
                }

                renderCart();
            });

            // 5. Badilisha idadi au futa bidhaa ndani ya kikapu
            cartTableBody.addEventListener('input', function(e) {
                if (e.target.classList.contains('change-qty-input')) {
                    const id = e.target.getAttribute('data-id');
                    const val = parseInt(e.target.value) || 0;
                    cart[id].quantity = val;
                    updatePosTotals
                        (); // Piga hesabu na kagua stoki hapa hapa bila kurender upya jedwali zima
                }
            });

            cartTableBody.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-cart-item')) {
                    const id = e.target.getAttribute('data-id');
                    delete cart[id];
                    renderCart();
                }
            });

            // Kusikiliza mabadiliko ya kodi na punguzo ili kurefresha mahesabu kiotomatiki
            taxInput.addEventListener('input', updatePosTotals);
            discountInput.addEventListener('input', updatePosTotals);

            // 6. TUMA DATA KWENDA DATABASE KUPITIA AJAX (Checkout Processing)
            submitPosBtn.addEventListener('click', function() {
                const customerId = document.getElementById('pos_customer_id').value;
                const warehouseId = document.getElementById('pos_warehouse_id').value;
                const keys = Object.keys(cart);

                if (!warehouseId) {
                    alert('Tafadhali chagua Ghala la kutolea mzigo kwanza!');
                    return;
                }

                if (keys.length === 0) {
                    alert('Kikapu kiko wazi! Chagua bidhaa kabla ya kulipia.');
                    return;
                }

                let itemsArray = keys.map(id => {
                    return {
                        product_id: id,
                        quantity: cart[id].quantity
                    };
                });

                submitPosBtn.disabled = true;
                submitPosBtn.textContent = 'Inachakata Malipo...';

                fetch("{{ route('pos.store') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            customer_id: customerId,
                            warehouse_id: warehouseId,
                            discount: discountInput.value,
                            tax_percentage: taxInput
                                .value, // Tuma pia asilimia ya kodi iliyoandikwa kwa mkono
                            items: itemsArray
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert(data.message);
                            window.location.href = data.redirect_url;
                        } else {
                            alert('Hitilafu: ' + data.message);
                            submitPosBtn.disabled = false;
                            submitPosBtn.textContent = 'Kamilisha Malipo (Pay Now)';
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                        alert("Kuna hitilafu ya kimtandao imetokea.");
                        submitPosBtn.disabled = false;
                        submitPosBtn.textContent = 'Kamilisha Malipo (Pay Now)';
                    });
            });
        });
    </script>
@endsection
