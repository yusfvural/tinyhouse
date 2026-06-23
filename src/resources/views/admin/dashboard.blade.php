@extends('layouts.admin')

@section('content')
<div class="mb-4">
    <h1 class="section-title mb-2">Admin Dashboard</h1>
    <p class="text-muted">Sistem genelindeki tüm aktiviteleri ve istatistikleri buradan yönetebilirsiniz.</p>
</div>

<!-- Stats Kartları -->
<div class="row g-4 mb-5">
    <!-- Toplam Kullanıcı Sayısı -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon primary me-3">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium text-uppercase mb-1">Toplam Kullanıcı</div>
                    <div class="h4 mb-0 fw-bold">{{ number_format($totalUsers) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aktif Rezervasyon Sayısı -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon success me-3">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium text-uppercase mb-1">Aktif Rezervasyonlar</div>
                    <div class="h4 mb-0 fw-bold">{{ number_format($activeReservations) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toplam Gelir -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon info me-3">
                    <i class="fas fa-lira-sign"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium text-uppercase mb-1">Toplam Gelir</div>
                    <div class="h4 mb-0 fw-bold">₺{{ number_format($totalRevenue, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toplam İlan Sayısı -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon warning me-3">
                    <i class="fas fa-home"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium text-uppercase mb-1">Toplam İlan</div>
                    <div class="h4 mb-0 fw-bold">{{ isset($totalHouses) ? number_format($totalHouses) : '0' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hızlı İşlemler -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-bolt me-2 text-primary"></i>Hızlı İşlemler
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-outline-primary d-block">
                            <i class="fas fa-user-plus me-2"></i>Yeni Kullanıcı Ekle
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-success d-block">
                            <i class="fas fa-users-cog me-2"></i>Kullanıcıları Yönet
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.tiny-houses.index') }}" class="btn btn-outline-warning d-block">
                            <i class="fas fa-home me-2"></i>İlanları İncele
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="{{ route('admin.reservations.index') }}" class="btn btn-outline-info d-block">
                            <i class="fas fa-calendar-check me-2"></i>Rezervasyonları Görüntüle
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik ve Son Aktiviteler -->
<div class="row g-4">
    <!-- Gelir Grafiği -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-line me-2 text-success"></i>Aylık Gelir Grafiği (Son 12 Ay)
                </h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:300px">
                    <canvas id="myAreaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Sistem İstatistikleri -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-pie me-2 text-info"></i>Sistem İstatistikleri
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Ev Sahipleri</span>
                        <span class="fw-bold">{{ $ownerCount ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $totalUsers > 0 ? (($ownerCount ?? 0) / $totalUsers) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Kiracılar</span>
                        <span class="fw-bold">{{ $tenantCount ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $totalUsers > 0 ? (($tenantCount ?? 0) / $totalUsers) * 100 : 0 }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">Bekleyen Rezervasyonlar</span>
                        <span class="fw-bold">{{ $pendingReservations ?? 0 }}</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ ($activeReservations + ($pendingReservations ?? 0)) > 0 ? (($pendingReservations ?? 0) / ($activeReservations + ($pendingReservations ?? 0))) * 100 : 0 }}%"></div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Chart configuration
const ctx = document.getElementById('myAreaChart');
if (ctx) {
    const chartLabels = @json($chartLabels ?? []);
    const chartData = @json($chartData ?? []);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Gelir (₺)',
                data: chartData,
                fill: true,
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                borderColor: '#dc2626',
                borderWidth: 2,
                tension: 0.4,
                pointBackgroundColor: '#dc2626',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₺' + value.toLocaleString('tr-TR');
                        }
                    },
                    grid: {
                        color: '#e2e8f0'
                    }
                },
                x: {
                    grid: {
                        color: '#e2e8f0'
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
}
</script>
@endpush
