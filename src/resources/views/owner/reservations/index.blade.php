@extends('layouts.owner')

@section('content')
<div class="mb-4">
    <h2 class="section-title mb-2">
        <i class="fas fa-calendar-check me-2"></i>Gelen Rezervasyonlar
    </h2>
    <p class="text-muted">Tiny house'larınız için gelen rezervasyon taleplerini yönetin</p>
</div>

@forelse ($reservations as $reservation)
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <!-- Müşteri ve Ev Bilgileri -->
                <div class="col-lg-4 mb-3 mb-lg-0">
                    <div class="d-flex align-items-start">
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                             style="width: 50px; height: 50px;">
                            <i class="fas fa-user text-muted"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-medium">{{ $reservation->user->name }} {{ $reservation->user->surname }}</h6>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-home me-1"></i>{{ $reservation->tinyHouse->title }}
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-hashtag me-1"></i>Rezervasyon #{{ $reservation->id }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Tarihler -->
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

                <!-- Tutar -->
                <div class="col-lg-2 mb-3 mb-lg-0 text-center">
                    <div class="fw-bold text-primary h6 mb-1">₺{{ number_format($reservation->total_price, 0) }}</div>
                    <small class="text-muted">Toplam Tutar</small>
                </div>

                <!-- Durum -->
                <div class="col-lg-3 text-lg-end">
                    <div class="mb-3">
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

                    <!-- İşlem Butonları -->
                    @if ($reservation->status === 'pending')
                        <div class="btn-group-vertical btn-group-sm w-100" role="group">
                            <form action="{{ route('owner.reservations.update', $reservation->id) }}" method="POST" class="mb-2">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="confirmed">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-check me-1"></i>Onayla
                                </button>
                            </form>
                            <form action="{{ route('owner.reservations.update', $reservation->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="cancelled">
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-times me-1"></i>İptal Et
                                </button>
                            </form>
                        </div>
                    @else
                        <small class="text-muted">İşlem yapılamaz</small>
                    @endif
                </div>
            </div>

            <!-- Ek Bilgiler -->
            <hr class="my-3">
            <div class="row">
                <div class="col-md-4">
                    <small class="text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        Rezervasyon Tarihi: {{ $reservation->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">
                        <i class="fas fa-moon me-1"></i>
                        {{ $reservation->check_in->diffInDays($reservation->check_out) }} gece
                    </small>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">
                        <i class="fas fa-envelope me-1"></i>
                        {{ $reservation->user->email }}
                    </small>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <div class="card">
            <div class="card-body p-5">
                <i class="fas fa-calendar-times fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Henüz rezervasyon yok</h4>
                <p class="text-muted mb-4">Tiny house'larınız için henüz rezervasyon talebi gelmemiş.</p>
                <a href="{{ route('owner.tiny-houses.index') }}" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>İlanlarımı Görüntüle
                </a>
            </div>
        </div>
    </div>
@endforelse

<!-- Sayfalama -->
@if($reservations->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $reservations->links('vendor.pagination.bootstrap-5') }}
    </div>
@endif
@endsection
