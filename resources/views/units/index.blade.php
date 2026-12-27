@extends('layouts.erp.master')

@section('content')
<div class="container-fluid px-3">

    <div class="row my-3">
        <div class="col-sm-12">
            <div class="page-title-box p-3 bg-white rounded-3 shadow-sm border-0">
                <h4 class="page-title mb-1 fw-bold text-dark">⚖️ Usimamizi wa Vipimo (Units)</h4>
                <p class="text-dark mb-0 fs-12">Sanifisha vipimo vya msingi vya stoo kama Kilogram, Lita, au Katoni.</p>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2 fs-13">{{ session('error') }}</div>
    @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">Vipimo Vilizosajiliwa</h6>
                </div>
                <div class="card-body p-3">
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0 text-nowrap">
                            <thead class="table-light fs-11 text-uppercase text-dark fw-bold border-bottom">
                                <tr>
                                    <th class="ps-3 py-2.5">#</th>
                                    <th>Jina la Kipimo</th>
                                    <th>Kifupi chake</th>
                                    <th class="text-center">Idadi ya Bidhaa</th>
                                    <th class="text-end pe-3">Kitendo</th>
                                </tr>
                            </thead>
                            <tbody class="fs-12">
                                @forelse($units as $index => $unit)
                                    <tr>
                                        <td class="ps-3 fw-bold text-dark">{{ $index + 1 }}</td>
                                        <td class="fw-bold text-dark">{{ $unit->name }}</td>
                                        <td><code class="text-danger fw-bold px-2 py-0.5 bg-danger-subtle rounded fs-11">{{ $unit->short_name }}</code></td>
                                        <td class="text-center">
                                            <span class="badge bg-success-subtle text-success fw-bold px-2 rounded-pill fs-11">
                                                {{ $unit->products_count }} Bidhaa
                                            </span>
                                        </td>
                                        <td class="text-end pe-3">
                                            <form action="{{ route('units.destroy', $unit->id) }}" method="POST" onsubmit="return confirm('Je, una uhakika unataka kufuta kipimo hiki?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light border text-danger px-2 py-1 shadow-xs">
                                                    <i class="las la-trash-alt fs-14"></i> Futa
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-dark">Hakuna kipimo chochote kilichosajiliwa kwa sasa.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-3 bg-white sticky-top" style="top: 20px;">
                <div class="card-header bg-light border-0 py-3">
                    <h6 class="card-title mb-0 fw-bold text-dark">➕ Sajili Kipimo Kipya</h6>
                </div>
                <form action="{{ route('units.store') }}" method="POST">
                    @csrf
                    <div class="card-body p-3 fs-13">
                        <div class="mb-2.5">
                            <label class="form-label fw-semibold text-dark mb-1">Jina Kamili la Kipimo</label>
                            <input type="text" name="name" class="form-control form-control-sm @error('name') is-invalid @enderror" placeholder="Mfano: Kilogram, Pieces, Litre" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback fs-11">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold text-dark mb-1">Jina la Kifupi (Short Name)</label>
                            <input type="text" name="short_name" class="form-control form-control-sm @error('short_name') is-invalid @enderror" placeholder="Mfano: KG, PCS, L, BOX" value="{{ old('short_name') }}" required>
                            @error('short_name')
                                <div class="invalid-feedback fs-11">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer bg-light p-2 text-end">
                        <button type="submit" class="btn btn-sm btn-primary fw-bold px-3 shadow-sm">
                            <i class="las la-save me-1 fs-14"></i> Hifadhi Kipimo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
