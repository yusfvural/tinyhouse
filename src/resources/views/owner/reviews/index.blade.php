@extends('layouts.owner')

@section('content')
<div class="mb-4">
    <h2 class="section-title mb-2">
        <i class="fas fa-star me-2"></i>Gelen Yorumlar
    </h2>
    <p class="text-muted">İlanlarınıza yapılan tüm yorumları görüntüleyin ve değerlendirin</p>
</div>

<!-- İstatistik Kartları -->
<div class="row mb-5">
    <!-- Toplam Yorum Sayısı -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon primary me-3">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">Toplam Yorum</h6>
                        <h3 class="mb-0 fw-bold">{{ number_format($totalReviews) }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ortalama Puan -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon warning me-3">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">Ortalama Puan</h6>
                        <h3 class="mb-0 fw-bold">{{ $averageRating ? number_format($averageRating, 1) : '0.0' }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- En Yüksek Puan -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon success me-3">
                        <i class="fas fa-thumbs-up"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">5 Yıldız</h6>
                        <h3 class="mb-0 fw-bold">{{ $ratingDistribution[5] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- En Düşük Puan -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stats-icon danger me-3">
                        <i class="fas fa-thumbs-down"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small">1 Yıldız</h6>
                        <h3 class="mb-0 fw-bold">{{ $ratingDistribution[1] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Puan Dağılımı -->
@if($totalReviews > 0)
<div class="row mb-5">
    <div class="col-12">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">
                    <i class="fas fa-chart-bar text-primary me-2"></i>Puan Dağılımı
                </h5>
                <div class="row">
                    @for($star = 5; $star >= 1; $star--)
                        <div class="col-md-2 col-6 mb-3">
                            <div class="text-center">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    @for($i = 1; $i <= $star; $i++)
                                        <i class="fas fa-star text-warning me-1" style="font-size: 0.9rem;"></i>
                                    @endfor
                                </div>
                                <div class="progress mb-2" style="height: 8px;">
                                    <div class="progress-bar bg-warning"
                                         style="width: {{ $totalReviews > 0 ? (($ratingDistribution[$star] ?? 0) / $totalReviews) * 100 : 0 }}%">
                                    </div>
                                </div>
                                <small class="text-muted">{{ $ratingDistribution[$star] ?? 0 }} yorum</small>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Yorumlar Listesi -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-0 bg-white">
                <h5 class="card-title mb-0">
                    <i class="fas fa-list me-2"></i>Tüm Yorumlar
                </h5>
            </div>
            <div class="card-body p-0">
                @forelse($reviews as $review)
                    <div class="review-item p-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="row">
                            <!-- Müşteri ve Puan -->
                            <div class="col-lg-3 mb-3 mb-lg-0">
                                <div class="d-flex align-items-start">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                        <i class="fas fa-user text-muted"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-medium">{{ $review->user->name }}</h6>
                                        <div class="rating mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}" style="font-size: 0.8rem;"></i>
                                            @endfor
                                        </div>
                                        <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- İlan Bilgisi -->
                            <div class="col-lg-3 mb-3 mb-lg-0">
                                <div class="d-flex align-items-start">
                                    <div class="house-icon bg-primary rounded d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-home text-white" style="font-size: 0.9rem;"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1 fw-medium">{{ Str::limit($review->tinyHouse->title, 30) }}</h6>
                                        <p class="text-muted small mb-1">
                                            <i class="fas fa-map-marker-alt me-1"></i>{{ $review->tinyHouse->location ?? 'Konum belirtilmemiş' }}
                                        </p>
                                        <small class="text-muted">₺{{ number_format($review->tinyHouse->price_per_night) }}/gece</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Yorum İçeriği -->
                            <div class="col-lg-5">
                                @if($review->comment)
                                    <div class="comment-box bg-light rounded p-3">
                                        <p class="mb-0 small">{{ $review->comment }}</p>
                                    </div>
                                @else
                                    <div class="text-center py-2">
                                        <small class="text-muted fst-italic">Yazılı yorum bırakılmamış</small>
                                    </div>
                                @endif

                                <!-- Rezervasyon Bilgisi -->
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>
                                        Konaklama: {{ $review->reservation->check_in->format('d.m.Y') }} - {{ $review->reservation->check_out->format('d.m.Y') }}
                                    </small>
                                </div>
                            </div>

                            <!-- İşlemler -->
                            <div class="col-lg-1 text-end">
                                <a href="{{ route('owner.reviews.show', $review) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Detay Görüntüle">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted mb-2">Henüz yorum yok</h5>
                        <p class="text-muted mb-4">İlanlarınıza henüz hiç yorum yapılmamış.</p>
                        <a href="{{ route('owner.tiny-houses.index') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>İlanlarımı Görüntüle
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Pagination -->
@if($reviews->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $reviews->links('vendor.pagination.bootstrap-5') }}
    </div>
@endif

@endsection

@push('styles')
<style>
    .stats-card .stats-icon.danger {
        background-color: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .review-item:hover {
        background-color: #f8fafc;
    }

    .comment-box {
        border-left: 4px solid #3b82f6;
    }

    .house-icon {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
    }
</style>
@endpush
