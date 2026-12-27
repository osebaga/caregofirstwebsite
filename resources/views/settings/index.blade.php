@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box p-3 bg-white rounded-3 shadow-sm border-0">
                <h4 class="page-title mb-1 fw-bold text-dark">Core System Configuration Settings</h4>
                <p class="text-dark mb-0 fs-12">Manage business identification info, regional localization parameter vectors, financial metrics, and custom ID token prefixes.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('success') }}</div>
    @endif

    <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-2">
                    <div class="nav flex-column nav-pills" id="settingsTabs" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start fw-semibold fs-13 py-2.5 mb-1" id="general-tab" data-bs-toggle="pill" data-bs-target="#general-panel" type="button" role="tab">
                            Business Profile
                        </button>
                        <button class="nav-link text-start fw-semibold fs-13 py-2.5 mb-1" id="finance-tab" data-bs-toggle="pill" data-bs-target="#finance-panel" type="button" role="tab">
                            Finance & Localization
                        </button>
                        <button class="nav-link text-start fw-semibold fs-13 py-2.5 mb-1" id="prefixes-tab" data-bs-toggle="pill" data-bs-target="#prefixes-panel" type="button" role="tab">
                            Document Serial Prefixes
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-md-9">
                <div class="card border-0 shadow-sm rounded-3 bg-white">
                    <div class="card-body p-4">
                        <div class="tab-content" id="settingsTabsContent">

                            <div class="tab-pane fade show active" id="general-panel" role="tabpanel">
                                <h5 class="fw-bold text-dark mb-3 fs-15 border-bottom pb-2">Institution Identification Profile</h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Company / Institution Legal Name</label>
                                        <input type="text" name="company_name" value="{{ $settings->get('company_name', 'ERP Enterprise') }}" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Official Support Email Address</label>
                                        <input type="email" name="company_email" value="{{ $settings->get('company_email', 'info@enterprise.com') }}" class="form-control form-control-sm" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Contact Phone String</label>
                                        <input type="text" name="company_phone" value="{{ $settings->get('company_phone') }}" onkeypress="return /[0-9]/i.test(event.key)" class="form-control form-control-sm" placeholder="0XXXXXXX..." maxlength="10" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Upload Corporate Logo Asset</label>
                                        <input type="file" name="company_logo" class="form-control form-control-sm">
                                        @if($settings->get('company_logo'))
                                            <div class="mt-2 border rounded p-1 d-inline-block bg-light">
                                                <img src="{{ asset('uploads/system/' . $settings->get('company_logo')) }}" alt="Logo preview" style="height: 35px; width: auto;">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Physical Location Address Details</label>
                                        <textarea name="company_address" rows="3" class="form-control form-control-sm" placeholder="Street layout details, city boundary boxes...">{{ $settings->get('company_address') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="finance-panel" role="tabpanel">
                                <h5 class="fw-bold text-dark mb-3 fs-15 border-bottom pb-2">Financial Structures & Localization Mapping</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Currency Code Namespace</label>
                                        <input type="text" name="currency_code" value="{{ $settings->get('currency_code', 'TZS') }}" class="form-control form-control-sm" placeholder="e.g. USD, TZS" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Currency Output Symbol</label>
                                        <input type="text" name="currency_symbol" value="{{ $settings->get('currency_symbol', '/-') }}" class="form-control form-control-sm" placeholder="e.g. $, TSh" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Default Standard VAT Tax Rate (%)</label>
                                        <input type="text" onkeypress="return /[0-9]/i.test(event.key)" step="0.01" name="tax_rate" value="{{ $settings->get('tax_rate', '18.00') }}" class="form-control form-control-sm" required>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="prefixes-panel" role="tabpanel">
                                <h5 class="fw-bold text-dark mb-3 fs-15 border-bottom pb-2">Auto-Generated Document Number Prefixes</h5>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Sales Invoice Prefix Code</label>
                                        <input type="text" name="invoice_prefix" value="{{ $settings->get('invoice_prefix', 'INV') }}" class="form-control form-control-sm" required>
                                        <small class="text-dark fs-11">Produces format: e.g. INV-0024</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Stock Purchase Prefix Code</label>
                                        <input type="text" name="purchase_prefix" value="{{ $settings->get('purchase_prefix', 'PUR') }}" class="form-control form-control-sm" required>
                                        <small class="text-dark fs-11">Produces format: e.g. PUR-0081</small>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold text-dark fs-12 mb-1">Staff / System Users Prefix Reference</label>
                                        <input type="text" name="staff_prefix" value="{{ $settings->get('staff_prefix', 'STF') }}" class="form-control form-control-sm">
                                        <small class="text-dark fs-11">Produces format: e.g. STF-0012</small>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card-footer bg-light p-3 text-end rounded-bottom-3 border-top-0">
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-4 shadow-sm">
                            <i class="fas fa-save me-1"></i> Save Global System Settings
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
