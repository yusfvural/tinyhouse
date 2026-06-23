@extends('layouts.owner')

@section('content')
<div class="mb-4">
    <h2 class="section-title mb-2">
        <i class="fas fa-chart-line me-2"></i>Ev Sahibi Dashboard
    </h2>
    <p class="text-muted">İlanlarınız ve rezervasyonlarınızın özeti</p>
</div>

<!-- İstatistik Kartları -->
<div class="row mb-5">
    <!-- Toplam İlan Sayısı -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon primary me-3">
                        <i class="fas fa-home"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">Toplam İlan</h6>
                        <h3 class="mb-0 fw-bold">{{ $totalHouses }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toplam Rezervasyon Sayısı -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon success me-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">Toplam Rezervasyon</h6>
                        <h3 class="mb-0 fw-bold">{{ $totalReservations }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toplam Gelir -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon warning me-3">
                        <i class="fas fa-lira-sign"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">Toplam Gelir</h6>
                        <h3 class="mb-0 fw-bold">₺{{ number_format($totalRevenue, 0) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hızlı İşlemler -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">
                    <i class="fas fa-bolt text-primary me-2"></i>Hızlı İşlemler
                </h5>
                <div class="row">
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('owner.tiny-houses.create') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-plus me-2"></i>Yeni İlan Ekle
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('owner.tiny-houses.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-list me-2"></i>İlanları Görüntüle
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6 mb-3">
                        <a href="{{ route('owner.reservations.index') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-calendar me-2"></i>Rezervasyonlar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rezervasyon Takvimi ve Son Yorumlar -->
<div class="row">
    <!-- Rezervasyon Takvimi -->
    <div class="col-lg-8 mb-4">
        <div class="card">
            <div class="card-header border-0 bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-alt text-primary me-2"></i>Rezervasyon Takvimi
                </h5>
            </div>
            <div class="card-body">
                <div id="calendar" style="min-height: 500px;"></div>
            </div>
        </div>
    </div>

    <!-- Son Yorumlar -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header border-0 bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-star text-warning me-2"></i>Son Yorumlar
                </h5>
            </div>
            <div class="card-body">
                @if(isset($recentReviews) && $recentReviews->count() > 0)
                    <div class="reviews-list">
                        @foreach($recentReviews as $review)
                            <div class="review-item mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="d-flex align-items-start">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; min-width: 40px;">
                                        <i class="fas fa-user text-muted"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h6 class="mb-0 fw-medium">{{ $review->user->name }}</h6>
                                            <div class="rating">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}" style="font-size: 0.75rem;"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <p class="text-muted small mb-1">{{ Str::limit($review->tinyHouse->title, 25) }}</p>
                                        @if($review->comment)
                                            <p class="mb-1 small">{{ Str::limit($review->comment, 60) }}</p>
                                        @endif
                                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($recentReviews->count() >= 5)
                        <div class="text-center mt-3">
                            <a href="{{ route('owner.reviews.index') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>Tüm Yorumları Görüntüle
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">Henüz yorum yok</h6>
                        <p class="text-muted small mb-0">İlanlarınıza yapılan yorumlar burada görünecek.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    if (calendarEl) {
        var events = @json($calendarEvents ?? []);

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'tr',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            height: 'auto',
            events: events,
            eventColor: '#28a745',
            eventBorderColor: '#28a745',
            eventTextColor: '#ffffff',
            dayMaxEvents: true,
            moreLinkClick: 'popover',
            eventDidMount: function(info) {
                // Tooltip ekleme
                info.el.setAttribute('title', info.event.title + ' - ' + info.event.extendedProps.customer || '');
            },
            eventDisplay: 'block',
            displayEventTime: false
        });
        calendar.render();
    }
});
</script>
@endpush
