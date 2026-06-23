@extends('layouts.owner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-2">Yorum Detayı</h2>
        <p class="text-muted mb-0">{{ $review->tinyHouse->title }} ilanına yapılan yorum</p>
    </div>
    <a href="{{ route('owner.reviews.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Geri Dön
    </a>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-body p-4">
                <!-- Müşteri Bilgileri -->
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-user text-muted fa-lg"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="mb-1 fw-bold">{{ $review->user->name }} {{ $review->user->surname }}</h5>
                        <p class="text-muted mb-1">{{ $review->user->email }}</p>
                        <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }} tarihinde yorum yaptı</small>
                    </div>
                    <div class="text-end">
                        <div class="rating mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}" style="font-size: 1.2rem;"></i>
                            @endfor
                        </div>
                        <div class="badge bg-primary fs-6">{{ $review->rating }}/5</div>
                    </div>
                </div>

                <!-- İlan Bilgileri -->
                <div class="mb-4 pb-3 border-bottom">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-home me-2"></i>İlan Bilgileri
                    </h6>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>İlan Adı:</strong> {{ $review->tinyHouse->title }}</p>
                            <p class="mb-2"><strong>Konum:</strong> {{ $review->tinyHouse->location ?? 'Belirtilmemiş' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Kapasite:</strong> {{ $review->tinyHouse->capacity }} kişi</p>
                            <p class="mb-2"><strong>Gecelik Fiyat:</strong> ₺{{ number_format($review->tinyHouse->price_per_night) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Rezervasyon Bilgileri -->
                <div class="mb-4 pb-3 border-bottom">
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-calendar me-2"></i>Konaklama Bilgileri
                    </h6>
                    <div class="row">
                        <div class="col-md-4">
                            <p class="mb-2"><strong>Giriş Tarihi:</strong><br>{{ $review->reservation->check_in->format('d.m.Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong>Çıkış Tarihi:</strong><br>{{ $review->reservation->check_out->format('d.m.Y') }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="mb-2"><strong>Toplam:</strong><br>{{ $review->reservation->check_in->diffInDays($review->reservation->check_out) }} gece</p>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="mb-0"><strong>Toplam Tutar:</strong> ₺{{ number_format($review->reservation->total_price) }}</p>
                    </div>
                </div>

                <!-- Yorum İçeriği -->
                <div>
                    <h6 class="text-muted mb-3">
                        <i class="fas fa-comment me-2"></i>Yorum
                    </h6>
                    @if($review->comment)
                        <div class="comment-box bg-light rounded p-4">
                            <p class="mb-0" style="line-height: 1.6;">{{ $review->comment }}</p>
                        </div>
                    @else
                        <div class="text-center py-4 bg-light rounded">
                            <i class="fas fa-comment-slash text-muted fa-2x mb-2"></i>
                            <p class="text-muted mb-0">Bu yorum için yazılı bir metin bırakılmamış.</p>
                            <small class="text-muted">Müşteri sadece puan vermiş.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .comment-box {
        border-left: 4px solid #3b82f6;
        font-size: 1rem;
    }

    .rating .fas.fa-star {
        margin-right: 2px;
    }

    .avatar {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
    }
</style>
@endpush
