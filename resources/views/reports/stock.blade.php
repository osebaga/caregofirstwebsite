@extends('layouts.erp.master')

@section('content')
    <div class="container-fluid px-3">

        {{-- (Sehemu ya Kadi za Juu na Vichujio inabaki vile vile kama mwanzo) --}}

        {{-- SEHEMU YA GRAFU --}}
        <div class="row g-3 mb-4 d-print-none">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-pie text-primary me-2"></i> Stoki kwa Makundi
                        (Stock by Category)</h6>
                    <div style="height: 250px; position: relative;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-3">
                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-chart-bar text-success me-2"></i> Mtawanyiko wa
                        Stoki Maghalani</h6>
                    <div style="height: 250px; position: relative;">
                        <canvas id="warehouseChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- JEDWALI LA RIPOTI --}}
        <div class="card border-0 shadow-sm rounded-3 overflow-hidden bg-white mb-4">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light fs-11 text-uppercase fw-bold text-dark">
                            <tr>
                                <th class="ps-3 py-3">SKU / Code</th>
                                <th>Jina la Bidhaa</th>
                                <th>Kundi (Category)</th>
                                <th class="text-center">Stoki Kuu (All Warehouses)</th>
                                <th>Mchanganuo wa Maghala</th>
                                <th class="text-end">Bei (Selling)</th>
                                <th class="text-center">Hali</th>
                            </tr>
                        </thead>
                        <tbody class="fs-13">
                            @forelse($products as $product)
                                @php
                                    // MAREKEBISHO: Inasoma jumla ya stoki kutoka maghala yote iliyounganishwa
                                    $totalStockInAllWarehouses = $product->total_warehouse_stock ?? 0;
                                @endphp
                                <tr>
                                    <td class="ps-3 py-3 fw-mono text-dark">{{ $product->sku ?? 'N/A' }}</td>
                                    <td class="fw-bold text-dark">{{ $product->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-dark border-0 px-2 py-1 fs-11">
                                            📁 {{ $product->category->name ?? 'Haina Kundi' }}
                                        </span>
                                    </td>
                                    {{-- STOKI KUU INAYOONYESHA JUMLA YA MAGHALA YOTE --}}
                                    <td class="text-center fw-bold fs-14">
                                        <span class="{{ $totalStockInAllWarehouses <= 10 ? 'text-danger' : 'text-dark' }}">
                                            {{ number_format($totalStockInAllWarehouses) }} Pcs
                                        </span>
                                    </td>
                                    <td>
                                        @forelse($product->warehouses as $w)
                                            <span class="badge bg-light text-dark border me-1 fs-11 py-1">
                                                🏢 {{ $w->name }}: <strong
                                                    class="text-primary">{{ $w->pivot->stock }}</strong>
                                            </span>
                                        @empty
                                            <span class="text-dark fs-11 italic">⚠️ Haijawekwa ghalani</span>
                                        @endforelse
                                    </td>
                                    <td class="text-end fw-semibold text-primary">
                                        {{ number_format($product->selling_price, 0) }} TZS</td>
                                    <td class="text-center">
                                        @if ($totalStockInAllWarehouses <= 0)
                                            <span
                                                class="badge bg-danger text-danger bg-opacity-10 border border-danger border-opacity-20 px-2 rounded-pill fw-bold fs-11">Out
                                                of Stock</span>
                                        @elseif($totalStockInAllWarehouses <= 10)
                                            <span
                                                class="badge bg-warning text-warning bg-opacity-10 border border-warning border-opacity-20 px-2 rounded-pill fw-bold fs-11">Low
                                                Stock</span>
                                        @else
                                            <span
                                                class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-20 px-2 rounded-pill fw-bold fs-11">In
                                                Stock</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-dark">Hakuna taarifa za stoki
                                        zilizopatikana.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Pagination links --}}
                <div class="p-3 border-top bg-light-subtle d-print-none">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Kusoma data za Category zilizorekebishwa kutoka Controller
            const categoryLabels = {!! json_encode($categoryChartData->pluck('label')) !!};
            const categoryStocks = {!! json_encode(
                $categoryChartData->pluck('total_stock')->map(function ($val) {
                    return (int) $val;
                }),
            ) !!};

            const warehouseLabels = {!! json_encode($warehouseChartData->pluck('label')) !!};
            const warehouseStocks = {!! json_encode(
                $warehouseChartData->pluck('total_stock')->map(function ($val) {
                    return (int) $val;
                }),
            ) !!};

            // 1. FIX: Grafu ya Category sasa itajichora kwa usahihi kwa sababu data imepatikana
            const ctxCat = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctxCat, {
                type: 'doughnut',
                data: {
                    labels: categoryLabels,
                    datasets: [{
                        data: categoryStocks,
                        backgroundColor: ['#4f46e5', '#3b82f6', '#10b981', '#f59e0b', '#ef4444',
                            '#ec4899', '#8b5cf6'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                boxWidth: 12,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });

            // 2. FIX: Kupunguza unene wa nguzo (Bar size reduction) kwa kutumia `barThickness`
            const ctxWh = document.getElementById('warehouseChart').getContext('2d');
            new Chart(ctxWh, {
                type: 'bar',
                data: {
                    labels: warehouseLabels,
                    datasets: [{
                        label: 'Idadi ya Pcs',
                        data: warehouseStocks,
                        backgroundColor: '#10b981',
                        borderRadius: 4,
                        barThickness: 25 // <<< HAPA: Inapunguza ukubwa wa nguzo kuwa nyembamba na nadhifu
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#f3f4f6'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
