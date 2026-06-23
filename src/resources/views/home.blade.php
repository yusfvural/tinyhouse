@extends('layouts.tenant')

@section('content')
    <!-- Hero Section -->
    <div class="hero-section text-center">
        <h1 class="fw-bold mb-3 display-5">Tiny House Rezervasyon</h1>
        <p class="lead mb-4">Doğayla iç içe, konforlu tiny house deneyimi yaşayın. Türkiye'nin en güzel lokasyonlarında huzurlu bir tatil geçirin.</p>
        <a href="#houses" class="btn btn-light btn-lg">
            <i class="fas fa-search me-2"></i>Evleri İncele
        </a>
    </div>

    <!-- Özellikler Bölümü -->
    <section class="py-4 mb-4">
        <div class="container px-4">
            <div class="row gx-4">
                <div class="col-lg-4 mb-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt fa-2x"></i>
                        </div>
                        <h5>Güvenli Rezervasyon</h5>
                        <p class="text-muted mb-0">SSL korumalı güvenli ödeme sistemi</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-headset fa-2x"></i>
                        </div>
                        <h5>7/24 Destek</h5>
                        <p class="text-muted mb-0">Her zaman yanınızda müşteri desteği</p>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-medal fa-2x"></i>
                        </div>
                        <h5>Kaliteli Seçenekler</h5>
                        <p class="text-muted mb-0">Özenle seçilmiş tiny house'lar</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ev Listeleme Bölümü -->
    <section class="pt-2" id="houses">
        <div class="container px-4">
            <div class="text-center mb-4">
                <h2 class="section-title h3 mb-2">Tiny House'lar</h2>
                <p class="text-muted">En popüler ve beğenilen evlerimizi keşfedin</p>
            </div>

            <div class="row gx-4 row-cols-1 row-cols-md-2 row-cols-xl-3">
                @forelse ($tinyHouses as $house)
                    <div class="col mb-4">
                        <div class="card h-100 house-card">
                            <!-- Ev Resmi-->
                            <div class="position-relative">
                                @if($house->images->isNotEmpty())
                                    <img class="card-img-top" src="{{ Storage::url($house->images->first()->image_path) }}" alt="{{ $house->title }}" />
                                @else
                                    <img class="card-img-top" src="https://dummyimage.com/400x200/e2e8f0/64748b.jpg?text=Tiny+House" alt="Görsel Yok" />
                                @endif

                                <!-- Fiyat Badge -->
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="price-tag">
                                        ₺{{ number_format($house->price_per_night, 0) }}
                                    </span>
                                </div>

                                <!-- Kapasite Badge -->
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="location-badge">
                                        <i class="fas fa-users me-1"></i>{{ $house->capacity }}
                                    </span>
                                </div>
                            </div>

                            <!-- Ev Detayları-->
                            <div class="card-body p-3">
                                <h5 class="card-title mb-2">{{ $house->title }}</h5>
                                <p class="text-muted mb-2 small">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $house->location }}
                                </p>

                                <!-- Rating -->
                                @if($house->total_reviews > 0)
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center">
                                            <div class="rating me-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($house->average_rating))
                                                        <i class="fas fa-star text-warning" style="font-size: 0.75rem;"></i>
                                                    @else
                                                        <i class="far fa-star text-muted" style="font-size: 0.75rem;"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <span class="text-muted" style="font-size: 0.7rem;">
                                                {{ number_format($house->average_rating, 1) }} ({{ $house->total_reviews }})
                                            </span>
                                        </div>
                                    </div>
                                @else
                                    <div class="mb-2">
                                        <span class="text-muted" style="font-size: 0.7rem;">
                                            <i class="far fa-star text-muted me-1"></i>Henüz değerlendirilmemiş
                                        </span>
                                    </div>
                                @endif

                                <p class="card-text text-muted small mb-3">
                                    {{ Str::limit($house->description, 60) }}
                                </p>

                                <!-- Özellikler -->
                                <div class="d-flex justify-content-between text-muted small mb-3">
                                    <span><i class="fas fa-wifi me-1"></i>WiFi</span>
                                    <span><i class="fas fa-car me-1"></i>Otopark</span>
                                    <span><i class="fas fa-utensils me-1"></i>Mutfak</span>
                                </div>
                            </div>

                            <!-- İşlemler-->
                            <div class="card-footer bg-transparent border-0 p-3 pt-0">
                                <div class="d-grid">
                                    <a class="btn btn-primary" href="{{ route('tiny-houses.show', $house->id) }}">
                                        <i class="fas fa-eye me-1"></i>Detayları Gör
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fas fa-home fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Henüz ilan bulunmuyor</h5>
                            <p class="text-muted">Yakında yeni tiny house'lar eklenecek.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Sayfalama -->
            @if($tinyHouses->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $tinyHouses->links('vendor.pagination.bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    <!-- İstatistikler Bölümü -->
    <section class="py-4 mt-5">
        <div class="stats-section">
            <div class="row text-center">
                <div class="col-lg-3 col-6 mb-3">
                    <div class="p-3">
                        <i class="fas fa-home fa-2x text-primary mb-2"></i>
                        <h4 class="section-title">{{ $tinyHouses->total() ?? 50 }}+</h4>
                        <p class="text-muted small mb-0">Tiny House</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="p-3">
                        <i class="fas fa-users fa-2x text-success mb-2"></i>
                        <h4 class="section-title">1200+</h4>
                        <p class="text-muted small mb-0">Mutlu Müşteri</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="p-3">
                        <i class="fas fa-map-marker-alt fa-2x text-warning mb-2"></i>
                        <h4 class="section-title">25+</h4>
                        <p class="text-muted small mb-0">Şehir</p>
                    </div>
                </div>
                <div class="col-lg-3 col-6 mb-3">
                    <div class="p-3">
                        <i class="fas fa-star fa-2x text-orange mb-2"></i>
                        <h4 class="section-title">4.7</h4>
                        <p class="text-muted small mb-0">Ortalama Puan</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
