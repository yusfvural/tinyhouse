@extends('layouts.tenant')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="section-title mb-2">
            <i class="fas fa-calendar-check me-2"></i>Rezervasyonlarım
        </h2>
        <p class="text-muted">Geçmiş ve aktif rezervasyonlarınızı görüntüleyin</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger mb-4">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
        </div>
    @endif

    <div class="card border-1">
        <div class="card-body p-0">
            @forelse ($reservations as $reservation)
                <div class="border-bottom p-4">
                    <div class="row align-items-center">
                        <!-- Ev Bilgileri -->
                        <div class="col-lg-4 mb-3 mb-lg-0">
                            <h6 class="mb-2 fw-medium">
                                <a href="{{ route('tiny-houses.show', $reservation->tinyHouse) }}" class="text-decoration-none">
                                    {{ $reservation->tinyHouse->title }}
                                </a>
                            </h6>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $reservation->tinyHouse->location }}
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-hashtag me-1"></i>Rezervasyon #{{ $reservation->id }}
                            </p>
                        </div>

                        <!-- Tarih Bilgileri -->
                        <div class="col-lg-3 mb-3 mb-lg-0">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-sign-in-alt text-success me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Giriş</small>
                                    <span class="fw-medium">{{ $reservation->check_in->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-sign-out-alt text-danger me-2"></i>
                                <div>
                                    <small class="text-muted d-block">Çıkış</small>
                                    <span class="fw-medium">{{ $reservation->check_out->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Durum -->
                        <div class="col-lg-2 mb-3 mb-lg-0">
                            <span class="badge
                                @if($reservation->status == 'confirmed') bg-success
                                @elseif($reservation->status == 'pending') bg-warning text-dark
                                @else bg-danger
                                @endif">
                                @if($reservation->status == 'confirmed')
                                    <i class="fas fa-check me-1"></i>Onaylandı
                                @elseif($reservation->status == 'pending')
                                    <i class="fas fa-clock me-1"></i>Beklemede
                                @else
                                    <i class="fas fa-times me-1"></i>İptal Edildi
                                @endif
                            </span>
                        </div>

                        <!-- İşlemler -->
                        <div class="col-lg-3 text-lg-end">
                            @if ($reservation->status === 'pending')
                                <form action="{{ route('tenant.reservations.destroy', $reservation->id) }}" method="POST" class="delete-form d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times me-1"></i>İptal Et
                                    </button>
                                </form>
                            @elseif ($reservation->status === 'confirmed' && $reservation->check_out->isPast() && !$reservation->review)
                                <a href="{{ route('tenant.reviews.create', $reservation) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-star me-1"></i>Yorum Yap
                                </a>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted mb-2">Henüz rezervasyon yok</h5>
                    <p class="text-muted mb-4">İlk rezervasyonunuzu yapmak için evlerimizi inceleyin.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Evleri İncele
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Sayfalama -->
    @if($reservations->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $reservations->links() }}
        </div>
    @endif
</div>
@endsection
