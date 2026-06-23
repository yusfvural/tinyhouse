@extends('layouts.owner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="section-title mb-2">
            <i class="fas fa-home me-2"></i>İlanlarım
        </h2>
        <p class="text-muted">Tiny house ilanlarınızı yönetin</p>
    </div>
    <a href="{{ route('owner.tiny-houses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Yeni İlan Ekle
    </a>
</div>

@forelse ($tinyHouses as $house)
    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <!-- Ev Bilgileri -->
                <div class="col-lg-6 mb-3 mb-lg-0">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            @if($house->images->isNotEmpty())
                                <img src="{{ Storage::url($house->images->first()->image_path) }}"
                                     alt="{{ $house->title }}"
                                     class="rounded"
                                     style="width: 80px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                     style="width: 80px; height: 60px;">
                                    <i class="fas fa-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h6 class="mb-1 fw-medium">{{ $house->title }}</h6>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-map-marker-alt me-1"></i>{{ $house->location }}
                            </p>
                            <p class="text-muted small mb-1">
                                <i class="fas fa-users me-1"></i>{{ $house->capacity }} kişi
                            </p>
                            <p class="text-muted small mb-0">
                                <i class="fas fa-hashtag me-1"></i>ID: {{ $house->id }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fiyat ve Tarih -->
                <div class="col-lg-2 col-md-4 mb-3 mb-lg-0 text-center">
                    <div class="fw-bold text-primary h5 mb-1">₺{{ number_format($house->price_per_night, 0) }}</div>
                    <small class="text-muted">/ gece</small>
                </div>

                <!-- Durum -->
                <div class="col-lg-2 col-md-4 mb-3 mb-lg-0 text-center">
                    @if ($house->is_active)
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>Aktif
                        </span>
                        <br><small class="text-muted">Onaylandı</small>
                    @else
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-clock me-1"></i>Beklemede
                        </span>
                        <br><small class="text-muted">Onay bekliyor</small>
                    @endif
                </div>

                <!-- Tarih -->
                <div class="col-lg-2 col-md-4 mb-3 mb-lg-0 text-center">
                    <div class="small text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        {{ $house->created_at->format('d/m/Y') }}
                    </div>
                </div>

                <!-- İşlemler -->
                <div class="col-lg-12 col-md-12">
                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('tiny-houses.show', $house->id) }}"
                               class="btn btn-outline-info"
                               target="_blank">
                                <i class="fas fa-eye me-1"></i>Görüntüle
                            </a>
                            <a href="{{ route('owner.tiny-houses.edit', $house->id) }}"
                               class="btn btn-outline-warning">
                                <i class="fas fa-edit me-1"></i>Düzenle
                            </a>
                        </div>

                        <form action="{{ route('owner.tiny-houses.destroy', $house->id) }}"
                              method="POST"
                              class="delete-form d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-trash me-1"></i>Sil
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5">
        <div class="card">
            <div class="card-body p-5">
                <i class="fas fa-home fa-4x text-muted mb-4"></i>
                <h4 class="text-muted mb-3">Henüz ilan yok</h4>
                <p class="text-muted mb-4">İlk tiny house ilanınızı oluşturmak için butona tıklayın.</p>
                <a href="{{ route('owner.tiny-houses.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>İlk İlanı Oluştur
                </a>
            </div>
        </div>
    </div>
@endforelse

<!-- Sayfalama -->
@if($tinyHouses->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $tinyHouses->links() }}
    </div>
@endif
@endsection
