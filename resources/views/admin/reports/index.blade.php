{{-- resources/views/admin/reports/index.blade.php --}}
@extends('layouts.master')

@section('title', 'Laporan & Analitik')

@push('styles')
<style>
    .stat-card { background: #fff; border-radius: 0.6rem; padding: 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); border-left: 4px solid #1a3c5e; }
    .stat-card h6 { font-size: 0.85rem; color: #6c757d; font-weight: 600; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.04em; }
    .stat-card .value { font-size: 1.8rem; font-weight: 700; color: #1a3c5e; }
    .chart-card { background: #fff; border-radius: 0.6rem; padding: 1.5rem; box-shadow: 0 1px 4px rgba(0,0,0,.06); margin-bottom: 1.75rem; }
    .chart-title { font-size: 1rem; font-weight: 700; color: #1a3c5e; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem; }
</style>
@endpush

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-bar-chart-fill text-primary me-2"></i>
            Laporan & Analitik
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Laporan</li>
            </ol>
        </nav>
    </div>
</div>

{{-- ── SUMMARY STATS ───────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h6><i class="bi bi-check-circle text-success me-1"></i> Kupon Aktif</h6>
            <div class="value">{{ $activeCoupons }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h6><i class="bi bi-x-circle text-danger me-1"></i> Kupon Kadaluarsa</h6>
            <div class="value">{{ $expiredCoupons }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h6><i class="bi bi-ticket text-info me-1"></i> Total Kupon</h6>
            <div class="value">{{ $totalCoupons }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h6><i class="bi bi-graph-up text-warning me-1"></i> Total Pemakaian</h6>
            <div class="value">{{ $totalCouponUsage }}</div>
        </div>
    </div>
</div>

{{-- ── CHARTS ROW 1 ───────────────────────────── --}}
<div class="row g-4 mb-4">
    {{-- Sentiment Analysis (Pie) --}}
    <div class="col-lg-4">
        <div class="chart-card">
            <div class="chart-title">
                <i class="bi bi-pie-chart-fill text-primary"></i>
                Analisis Sentimen Rating
            </div>
            <canvas id="sentimentChart" height="200"></canvas>
            <div class="small text-muted mt-2">
                <div class="d-flex justify-content-between mb-1">
                    <span>Positif (4-5):</span><span class="fw-bold">{{ $positive }}</span>
                </div>
                <div class="d-flex justify-content-between mb-1">
                    <span>Netral (3):</span><span class="fw-bold">{{ $neutral }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Negatif (1-2):</span><span class="fw-bold">{{ $negative }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Rating Distribution (Bar) --}}
    <div class="col-lg-8">
        <div class="chart-card">
            <div class="chart-title">
                <i class="bi bi-bar-chart-fill text-success"></i>
                Distribusi Rating Produk
            </div>
            <canvas id="ratingChart" height="200"></canvas>
        </div>
    </div>
</div>

{{-- ── TOP RATED PRODUCTS ───────────────────────── --}}
<div class="row g-4">
    <div class="col-lg-12">
        <div class="chart-card">
            <div class="chart-title">
                <i class="bi bi-star-fill text-warning"></i>
                Top 5 Produk Terbaik (Rating Tertinggi)
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th class="py-2 px-3">Produk</th>
                            <th class="py-2 px-3 text-center">Rating Rata-rata</th>
                            <th class="py-2 px-3 text-center">Jumlah Review</th>
                            <th class="py-2 px-3">Visualisasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topRatedProducts as $product)
                        <tr>
                            <td class="py-3 px-3 fw-semibold">{{ $product->name }}</td>
                            <td class="py-3 px-3 text-center">
                                <span class="badge bg-success">{{ number_format($product->avg_rating, 1) }}/5</span>
                            </td>
                            <td class="py-3 px-3 text-center">
                                <span class="badge bg-info">{{ $product->review_count }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="progress" style="height: 1.5rem;">
                                    <div class="progress-bar bg-success"
                                         style="width: {{ ($product->avg_rating/5)*100 }}%"
                                         role="progressbar">
                                        <small class="text-white fw-bold" style="font-size: 0.7rem;">
                                            {{ round(($product->avg_rating/5)*100) }}%
                                        </small>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                Belum ada data review
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // ── Sentiment Pie Chart ───────────────────────────────────────
    const sentimentCtx = document.getElementById('sentimentChart').getContext('2d');
    new Chart(sentimentCtx, {
        type: 'doughnut',
        data: {
            labels: ['Positif (4-5)', 'Netral (3)', 'Negatif (1-2)'],
            datasets: [{
                data: [{{ $positive }}, {{ $neutral }}, {{ $negative }}],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderColor: ['#fff', '#fff', '#fff'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 15 }
                }
            }
        }
    });

    // ── Rating Distribution Bar Chart ──────────────────────────────
    const ratingCtx = document.getElementById('ratingChart').getContext('2d');
    new Chart(ratingCtx, {
        type: 'bar',
        data: {
            labels: ['⭐⭐⭐⭐⭐ (5)', '⭐⭐⭐⭐ (4)', '⭐⭐⭐ (3)', '⭐⭐ (2)', '⭐ (1)'],
            datasets: [{
                label: 'Jumlah Review',
                data: [
                    {{ $ratingDistribution[5] ?? 0 }},
                    {{ $ratingDistribution[4] ?? 0 }},
                    {{ $ratingDistribution[3] ?? 0 }},
                    {{ $ratingDistribution[2] ?? 0 }},
                    {{ $ratingDistribution[1] ?? 0 }}
                ],
                backgroundColor: ['#28a745', '#20c997', '#ffc107', '#fd7e14', '#dc3545'],
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
