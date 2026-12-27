@extends('layouts.erp.master')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Orodha ya Mauzo (Sales Invoices)</h4>
                    <p class="text-dark fs-13 mb-0">Simamia ankara za mauzo na uhuishaji wa stoki.</p>
                </div>
                <a href="{{ route('sales.create') }}" class="btn btn-primary fw-semibold px-3">➕ Rekodi Mauzo Mapya</a>
            </div>
        </div>

        {{-- Ujumbe wa Mafanikio --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong>🎉 Safi!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Ujumbe wa Hitilafu ya Stoki kufeli wakati wa ku-approve --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <strong>⚠️ Hitilafu:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3 p-4 bg-white">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Namba ya Invoice</th>
                            <th>Mteja</th>
                            <th>Tarehe</th>
                            <th class="text-end">Jumla (Total)</th>
                            <th class="text-end">Punguzo</th>
                            <th class="text-end">Jumla Kuu</th>
                            <th class="text-center">Hali (Status)</th>
                            <th class="text-center" style="width: 15%;">Vitendo (Action)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td><span class="fw-bold text-primary">{{ $sale->sale_no }}</span></td>
                                <td>{{ $sale->customer->name ?? 'Mteja wa Kawaida' }}</td>
                                <td>{{ date('d-M-Y', strtotime($sale->sale_date)) }}</td>
                                <td class="text-end">{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="text-end text-success">-{{ number_format($sale->discount, 2) }}</td>
                                <td class="text-end fw-bold text-dark">{{ number_format($sale->grand_total, 2) }} TZS</td>
                                <td class="text-center">
                                    <span
                                        class="badge {{ $sale->status === 'COMPLETED' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} px-2 py-1 fs-11">
                                        {{ $sale->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($sale->status === 'DRAFT')
                                        {{-- Fomu ya kubadilisha kuwa COMPLETED papo hapo --}}
                                        <form action="{{ route('sales.updateStatus', $sale->id) }}" method="POST"
                                            onsubmit="return confirm('Je, una uhakika unataka kukamilisha mauzo haya? Stoki itakatwa ghalani mara moja!');"
                                            class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="COMPLETED">
                                            <button type="submit"
                                                class="btn btn-sm btn-outline-success fw-semibold py-1 px-2 fs-12">
                                                ✅ Approve Sale
                                            </button>
                                        </form>
                                    @else
                                        {{-- Kama tayari imeshakuwa COMPLETED, ionyeshe kitufe kilichofungwa --}}
                                        <button class="btn btn-sm btn-light text-dark fw-normal py-1 px-2 fs-12 border-0"
                                            disabled>
                                            🔒 Hakuna Tendo
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-dark">Hakuna taarifa za mauzo
                                    zilizopatikana.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3 p-3">
            {{ $sales->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
