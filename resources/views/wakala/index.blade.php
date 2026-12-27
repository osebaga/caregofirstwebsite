@extends('layouts.erp.master')

@section('content')
<div class="container-fluid">

    <div class="row mb-3" id="wakala-header-section">
        <div class="col-sm-12">
            <div class="page-title-box d-md-flex justify-content-md-between align-items-center">
                <h4 class="page-title fw-bold text-dark mb-2 mb-md-0">📳 Huduma za Mawakala (Wakala Dashboard)</h4>
                <div class="border border-success-subtle px-3 py-2 rounded-3 shadow-sm" id="total-commission-card" style="background-color: rgb(45, 120, 163)">
                    <span class="text-white small fw-semibold d-block text-uppercase">Jumla ya Kamisheni (Profit)</span>
                    <h4 class="fw-bold text-white mb-0" style="font-size: 20px;">{{ number_format($totalCommission, 2) }} <span class="fs-12 fw-normal">TZS</span></h4>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4" id="cards-container">
        @foreach($providers as $prov)
            @php
                $name = strtolower($prov->name);
                if (str_contains($name, 'm-pesa') || str_contains($name, 'voda') || str_contains($name, 'vodacom')) {
                    $bgGradient = 'linear-gradient(135deg, #e60000 0%, #e60000 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#e11d48';
                } elseif (str_contains($name, 'mixx by yas') || str_contains($name, 'tigo')) {
                    $bgGradient = 'linear-gradient(135deg, #00377d 0%, #00377d 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#ffd100';
                } elseif (str_contains($name, 'airtel')) {
                    $bgGradient = 'linear-gradient(135deg, #e30613 0%, #e30613 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#ea580c';
                } elseif (str_contains($name, 'halo')) {
                    $bgGradient = 'linear-gradient(135deg, #ff7e14 0%, #ff7e14 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#d97706';
                } elseif (str_contains($name, 't-pesa') || str_contains($name, 'ttcl')) {
                    $bgGradient = 'linear-gradient(135deg, #fdcd07 0%, #fdcd07 100%)';
                    $textColor = '#010101';
                    $badgeBg = '#58a0da';
                }elseif (str_contains($name, 'CRDB') || str_contains($name, 'crdb')) {
                    $bgGradient = 'linear-gradient(135deg, #0a9546 0%, #0a9546 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#166208';
                }
                elseif (str_contains($name, 'NMB') || str_contains($name, 'nmb')) {
                    $bgGradient = 'linear-gradient(135deg, #005baa 0%, #005baa 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#f37021';
                }
                elseif (str_contains($name, 'NBC') || str_contains($name, 'nbc')) {
                    $bgGradient = 'linear-gradient(135deg, #2648a1 0%, #2648a1 100%)';
                    $textColor = '#ffffff';
                    $badgeBg = '#ff2e48';
                }
                 else {
                    $bgGradient = 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)';
                    $textColor = '#334155';
                    $badgeBg = '#64748b';
                }
            @endphp

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 h-100" style="background: {{ $bgGradient }}; border-left: 5px solid {{ $badgeBg }} !important; transition: transform 0.2s;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge rounded-pill mb-2 px-2.5 py-1" style="background-color: {{ $badgeBg }}; color: {{ $textColor == '#ffffff' ? '#ffffff' : '#010101' }} !important; font-size: 11px; font-weight: 600;">
                                    {{ $prov->name }}
                                </span>
                                <p class="small mb-1 opacity-75" style="color: {{ $textColor }};">
                                    Till No: <strong class="fw-bold">{{ $prov->agent_number ?? 'N/A' }}</strong>
                                </p>
                                <h4 class="mt-1 mb-1 fw-bold fs-16" style="color: {{ $textColor }};">
                                    {{ number_format($prov->current_float, 2) }} <span class="fs-10 fw-normal opacity-75">Float</span>
                                </h4>
                                <p class="small mb-0 fw-medium opacity-75" style="color: {{ $textColor }};">
                                    Cash: {{ number_format($prov->current_cash, 2) }} TZS
                                </p>
                            </div>
                            <div class="text-end">
                                <div class="d-flex justify-content-center align-items-center rounded-circle bg-white bg-opacity-70 shadow-sm" style="width: 38px; height: 38px; color: {{ $badgeBg }};">
                                    <i class="iconoir-phone fs-18"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        {{-- @if(isset($bankBalances))
            @foreach(['NMB' => '#005baa', 'CRDB' => '#73b93c', 'NBC' => '#cc0000'] as $bankName => $bankColor)
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm border-0 h-100" style="background: #ffffff; border-left: 5px solid {{ $bankColor }} !important;">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge text-white rounded-pill mb-2 px-2.5 py-1" style="background-color: {{ $bankColor }}; font-size: 11px; font-weight: 600;">
                                        🏦 {{ $bankName }} Bank
                                    </span>
                                    <p class="small mb-1 text-dark">Akaunti ya Uwakala</p>
                                    <h4 class="mt-1 mb-1 fw-bold text-dark fs-16">
                                        {{ number_format($bankBalances[$bankName] ?? 0, 2) }} <span class="fs-10 fw-normal text-dark">TZS</span>
                                    </h4>
                                </div>
                                <div class="text-end">
                                    <div class="d-flex justify-content-center align-items-center rounded-circle bg-light shadow-sm" style="width: 38px; height: 38px; color: {{ $bankColor }};">
                                        <i class="iconoir-bank fs-18"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif --}}
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-md-5">
            <div class="card border-0 border-top border-3 border-primary shadow-sm rounded-3 bg-white sticky-md-top" style="top: 20px; z-index: 10;">
                <div class="card-header bg-white border-0 pt-3 pb-0">
                    <h5 class="card-title fw-bold text-dark mb-0">➕ Rekodi Muamala Mpya</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('wakala.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Chagua Mtandao <span class="text-danger">*</span></label>
                            <select name="provider_id" class="form-select form-select-sm border-light-subtle" required>
                                <option value="">-- Chagua Mtandao --</option>
                                @foreach($providers as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }} (Till: {{ $p->agent_number }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Aina ya Muamala <span class="text-danger">*</span></label>
                            <select name="transaction_type" id="transaction_type" class="form-select form-select-sm border-light-subtle" required>
                                <option value="deposit">💵 Kuweka Pesa (Deposit)</option>
                                <option value="withdraw">📲 Kutoa Pesa (Withdraw)</option>
                                <option value="float_topup">🔄 Kuongeza Mtaji (Float Top-up)</option>
                                <option value="cash_topup">💰 Kuongeza Float kwa Cash (Cash Top-up)</option>
                            </select>
                        </div>

                        <div class="mb-3 d-none" id="super_agent_container">
                            <label class="form-label fw-semibold small text-dark">Chagua Super Agent / Benki <span class="text-danger">*</span></label>
                            <select name="super_agent" id="super_agent" class="form-select form-select-sm border-primary">
                                <option value="">-- Chagua Benki/Super Agent --</option>
                                <option value="NMB">NMB Bank</option>
                                <option value="CRDB">CRDB Bank</option>
                                <option value="NBC">NBC Bank</option>
                                <option value="Wakala Mkuu">Wakala Mkuu (Super Agent)</option>
                            </select>
                        </div>

                        <div class="mb-3" id="txid_container">
                            <label class="form-label fw-semibold small text-dark">Namba ya Muamala (TxID) <span class="text-danger">*</span></label>
                            <input type="text" name="transaction_id" id="transaction_id" class="form-control form-control-sm text-uppercase border-light-subtle" placeholder="Mfano: SRE4556GH7" required>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-6" id="float_amount_container">
                                <label class="form-label fw-semibold small text-dark">Kiasi (Float Amount) <span class="text-danger">*</span></label>
                                <input type="number" name="amount" id="amount_input" class="form-control form-control-sm border-light-subtle" min="0" placeholder="Kiasi cha Float" required>
                            </div>
                            <div class="col-6" id="cash_amount_container">
                                <label class="form-label fw-semibold small text-dark">Kiasi cha Cash (Hadi) <span class="text-danger">*</span></label>
                                <input type="number" name="cash_amount" id="cash_amount_input" class="form-control form-control-sm border-light-subtle" min="0" placeholder="Kiasi cha Cash">
                            </div>
                        </div>

                        <div class="mb-3" id="commission_container">
                            <label class="form-label fw-semibold small text-dark">Kamisheni Inayotarajiwa (Commission)</label>
                            <input type="number" step="0.01" name="expected_commission" class="form-control form-control-sm border-light-subtle" placeholder="0.00">
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-dark">Maelezo ya Ziada (Note)</label>
                            <textarea name="description" class="form-control form-control-sm border-light-subtle" rows="2" placeholder="Andika maelezo ya ziada hapa (Hiari)..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-sm btn-primary w-100 fw-semibold py-2 shadow-sm">Hifadhi Muamala</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8 col-md-7">
            <div class="card border-0 shadow-sm rounded-3 bg-white" id="transactions-table-container">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-bold text-dark mb-0">📋 Kumbukumbu za Miamala</h5>

                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle fw-semibold d-flex align-items-center gap-1 shadow-xs" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="iconoir-calendar fs-14"></i>
                            <span>
                                @if(request('filter') == 'custom' && request('start_date') && request('end_date'))
                                    📅 {{ request('start_date') }} - {{ request('end_date') }}
                                @else
                                    @switch(request('filter'))
                                        @case('today') Ripoti ya Leo @break
                                        @case('yesterday') Ripoti ya Jana @break
                                        @case('last_yesterday') Ripoti ya Juzi @break
                                        @case('week') Wiki Hii @break
                                        @case('this_month') Mwezi Huu @break
                                        @case('last_month') Mwezi Uliopita @break
                                        @default Chuja Ripoti
                                    @endswitch
                                @endif
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-light-subtle" aria-labelledby="filterDropdown">
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'today' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'today', 'start_date' => null, 'end_date' => null]) }}">📅 Leo (Today)</a></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'yesterday' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'yesterday', 'start_date' => null, 'end_date' => null]) }}">⏳ Jana (Yesterday)</a></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'last_yesterday' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'last_yesterday', 'start_date' => null, 'end_date' => null]) }}">⏮️ Juzi (Last Yesterday)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'week' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'week', 'start_date' => null, 'end_date' => null]) }}">📊 Wiki Hii (This Week)</a></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'this_month' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'this_month', 'start_date' => null, 'end_date' => null]) }}">📈 Mwezi Huu (This Month)</a></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'last_month' ? 'active bg-primary text-white' : '' }}" href="{{ request()->fullUrlWithQuery(['filter' => 'last_month', 'start_date' => null, 'end_date' => null]) }}">📉 Mwezi Uliopita (Last Month)</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 {{ request('filter') == 'custom' ? 'active bg-primary text-white' : '' }}" href="#" data-bs-toggle="modal" data-bs-target="#customDateModal">⚙️ Tarehe Maalum... (Custom)</a></li>

                            @if(request('filter'))
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-menu-item dropdown-item fs-13 py-1.5 text-danger fw-medium" href="{{ request()->url() }}">❌ Ondoa Kichujio</a></li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light text-dark small">
                                <tr>
                                    <th class="ps-3">TxID</th>
                                    <th>Mtandao</th>
                                    <th>Aina ya Muamala</th>
                                    <th class="text-end">Kiasi (Float)</th>
                                    <th class="text-end">Cash (TZS)</th>
                                    <th class="text-end">Kamisheni</th>
                                    <th class="ps-4">Mhudumu</th>
                                </tr>
                            </thead>
                            <tbody class="fs-13">
                                @forelse($transactions as $tx)
                                    <tr>
                                        <td class="ps-3">
                                            <code class="fw-bold text-primary">{{ $tx->transaction_id ?? 'N/A' }}</code>
                                            @if($tx->created_at)
                                                <small class="text-dark d-block" style="font-size: 10px;">{{ $tx->created_at->format('d M, H:i') }}</small>
                                            @endif
                                        </td>
                                        <td><span class="fw-semibold text-dark">{{ $tx->provider->name }}</span></td>
                                        <td>
                                            @if($tx->transaction_type == 'deposit')
                                                <span class="badge bg-danger-subtle text-danger rounded-pill border border-danger-subtle px-2">Deposit (Kuweka)</span>
                                            @elseif($tx->transaction_type == 'withdraw')
                                                <span class="badge bg-success-subtle text-success rounded-pill border border-success-subtle px-2">Withdraw (Kutoa)</span>
                                            @elseif($tx->transaction_type == 'cash_topup')
                                                <span class="badge bg-warning-subtle text-warning rounded-pill border border-warning-subtle px-2">Cash Top-up</span>
                                            @else
                                                <span class="badge bg-info-subtle text-info rounded-pill border border-info-subtle px-2 mb-1 d-block text-center">Float Top-up</span>
                                                @if(isset($tx->super_agent))
                                                    <small class="text-dark d-block text-center fw-medium" style="font-size: 10px;">Kupitia: <b>{{ $tx->super_agent }}</b></small>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold text-dark">{{ number_format($tx->amount, 2) }}</td>
                                        <td class="text-end fw-medium text-dark">{{ number_format($tx->cash_amount ?? 0, 2) }}</td>
                                        <td class="text-end text-success fw-bold">+{{ number_format($tx->expected_commission, 2) }}</td>
                                        <td class="text-dark small ps-4">
                                            <i class="iconoir-user fs-12 me-1 align-middle opacity-50"></i>{{ $tx->user->name ?? 'System' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-dark py-5">
                                            <div class="py-3">
                                                <i class="iconoir-page-flip fs-28 opacity-25 d-block mb-2"></i>
                                                Hakuna miamala iliyopatikana.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($transactions->hasPages())
                    <div class="card-footer bg-white border-0 py-3">{{ $transactions->appends(request()->query())->links('pagination::bootstrap-5') }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="customDateModal" tabindex="-1" aria-labelledby="customDateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light py-2.5">
                <h6 class="modal-title fw-bold text-dark" id="customDateModalLabel">📅 Chagua Kipindi Maalum</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 10px;"></button>
            </div>
            <form action="{{ request()->url() }}" method="GET">
                <input type="hidden" name="filter" value="custom">
                <div class="modal-body py-3">
                    <div class="mb-2.5">
                        <label class="form-label small fw-semibold text-dark mb-1">Kuanzia Tarehe</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date', date('Y-m-d')) }}" required>
                    </div>
                    <div class="mb-1">
                        <label class="form-label small fw-semibold text-dark mb-1">Kuishia Tarehe</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date', date('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2 d-flex justify-content-between">
                    <button type="button" class="btn btn-xs btn-secondary fw-medium py-1" data-bs-dismiss="modal">Funga</button>
                    <button type="submit" class="btn btn-xs btn-primary fw-medium py-1 px-3">Onyesha Ripoti</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- @vite(['resources/js/app.js']) --}}
<script type="module">
    document.addEventListener('DOMContentLoaded', function() {
        const transactionTypeSelect = document.getElementById('transaction_type');
        const superAgentContainer = document.getElementById('super_agent_container');
        const superAgentSelect = document.getElementById('super_agent');

        // Element za kuficha/kuonesha
        const txidContainer = document.getElementById('txid_container');
        const transactionIdInput = document.getElementById('transaction_id');

        const floatAmountContainer = document.getElementById('float_amount_container');
        const amountInput = document.getElementById('amount_input');

        const cashAmountContainer = document.getElementById('cash_amount_container');
        const cashAmountInput = document.getElementById('cash_amount_input');

        const commissionContainer = document.getElementById('commission_container');

        function handleFormFieldsToggle() {
            const selectedType = transactionTypeSelect.value;

            if (selectedType === 'cash_topup') {
                // 1. Ficha TxID, Float Amount, na Commission
                txidContainer.classList.add('d-none');
                transactionIdInput.removeAttribute('required');
                transactionIdInput.value = '';

                floatAmountContainer.classList.add('d-none');
                amountInput.removeAttribute('required');
                amountInput.value = '0'; // Thamani ya dharura kwa ajili ya validation ya html

                commissionContainer.classList.add('d-none');

                // 2. Onesha Cash Amount kwa upana kamili
                cashAmountContainer.classList.remove('col-6');
                cashAmountContainer.classList.add('col-12');
                cashAmountInput.setAttribute('required', 'required');

                // Ficha Super Agent
                superAgentContainer.classList.add('d-none');
                superAgentSelect.removeAttribute('required');
                superAgentSelect.value = '';

            } else {
                // Rudisha fomu katika muundo wa kawaida
                txidContainer.classList.remove('d-none');
                transactionIdInput.setAttribute('required', 'required');

                floatAmountContainer.classList.remove('d-none');
                amountInput.setAttribute('required', 'required');
                if(amountInput.value === '0') amountInput.value = '';

                commissionContainer.classList.remove('d-none');

                cashAmountContainer.classList.remove('col-12');
                cashAmountContainer.classList.add('col-6');
                cashAmountInput.removeAttribute('required');

                // Dhibiti Super Agent kwa ajili ya float_topup pekee
                if (selectedType === 'float_topup') {
                    superAgentContainer.classList.remove('d-none');
                    superAgentSelect.setAttribute('required', 'required');
                } else {
                    superAgentContainer.classList.add('d-none');
                    superAgentSelect.removeAttribute('required');
                    superAgentSelect.value = '';
                }
            }
        }

        transactionTypeSelect.addEventListener('change', handleFormFieldsToggle);
        handleFormFieldsToggle(); // Washa wakati ukurasa unafunguka mara ya kwanza

        // SILENT BROADCAST UPDATE (Kurefresh kimya kimya data mpya ikitokea kwenye DB)
        if (window.Echo) {
            window.Echo.channel('wakala-updates')
                .listen('.transaction.created', (e) => {
                    console.log('Muamala mpya umerekodiwa! Tunahuisha dashboard kimya kimya...');

                    fetch(window.location.href)
                        .then(response => response.text())
                        .then(html => {
                            let parser = new DOMParser();
                            let doc = parser.parseFromString(html, 'text/html');

                            // 1. Sasisha Jedwali la Miamala
                            let newTable = doc.getElementById('transactions-table-container');
                            let oldTable = document.getElementById('transactions-table-container');
                            if (newTable && oldTable) { oldTable.innerHTML = newTable.innerHTML; }

                            // 2. Sasisha Kadi zote za Salio la Mitandao na Benki
                            let newCards = doc.getElementById('cards-container');
                            let oldCards = document.getElementById('cards-container');
                            if (newCards && oldCards) { oldCards.innerHTML = newCards.innerHTML; }

                            // 3. Sasisha Kadi ya Jumla ya Kamisheni
                            let newCommission = doc.getElementById('total-commission-card');
                            let oldCommission = document.getElementById('total-commission-card');
                            if (newCommission && oldCommission) { oldCommission.innerHTML = newCommission.innerHTML; }
                        })
                        .catch(err => console.error('Imeshindwa kusasisha data ya dashboard:', err));
                });
        }
    });
</script>
@endsection
