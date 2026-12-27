@extends('layouts.erp.master')

@section('content')
<div class="container-fluid">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="h3 fw-bold text-dark">Ankara za Manunuzi</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('purchases.create') }}" class="btn btn-primary fw-semibold btn-sm">🧾 Sajili Ankara Mpya</a>
        </div>
    </div>

    @if(session()->has('message'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">{{ session('message') }}</div>
    @endif

    <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Namba ya Ankara</th>
                        <th>Muuzaji (Supplier)</th>
                        <th>Hali (Status)</th>
                        <th>Kodi / Punguzo</th>
                        <th class="text-end">Jumla Kuu (Grand Total)</th>
                        <th class="text-center">Vitendo (Actions)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $p)
                        <tr>
                            <td><code class="text-primary fw-bold fs-6">{{ $p->purchase_no }}</code></td>
                            <td class="fw-semibold text-dark">{{ $p->supplier->name }}</td>
                            <td>
                                @if($p->status === 'DRAFT')
                                    <span class="badge bg-warning text-dark">📋 DRAFT</span>
                                @elseif($p->status === 'RECEIVED')
                                    <span class="badge bg-success text-white">✅ RECEIVED</span>
                                @else
                                    <span class="badge bg-danger text-white">❌ CANCELLED</span>
                                @endif
                            </td>
                            <td>
                                <small class="d-block text-danger">Tax: +{{ number_format($p->tax, 2) }}</small>
                                <small class="d-block text-success">Disc: -{{ number_format($p->discount, 2) }}</small>
                            </td>
                            <td class="text-end fw-bold text-dark">{{ number_format($p->grand_total, 2) }} TZS</td>
                            <td class="text-center">
                                @if($p->status === 'DRAFT')
                                    {{-- Kitufe hiki ndio kinachoruhusu kupokea mzigo uliopo kwenye draft na kupandisha stoki --}}
                                    <form action="{{ route('purchases.receive', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success fw-semibold text-xs" onclick="return confirm('Je, umepokea mzigo huu kifizikia? Kitendo hiki kitaongeza stoki ghalani.')">
                                            📥 Receive Mzigo
                                        </button>
                                    </form>
                                    <form action="{{ route('purchases.cancel', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger text-xs ms-1" onclick="return confirm('Je, una uhakika wa kughairi ankara hii?')">
                                            Ghairi
                                        </button>
                                    </form>
                                @else
                                    <span class="text-dark text-xs">Imekamilika</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-dark py-4">Hakuna ankara za manunuzi zilizorekodiwa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $purchases->links('pagination::bootstrap-5') }}</div>
    </div>
</div>
@endsection
