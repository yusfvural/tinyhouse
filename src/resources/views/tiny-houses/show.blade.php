@extends('layouts.tenant')

@section('content')
<section class="py-4">
    <div class="container px-4 my-4">
        <div class="row gx-4 align-items-start">
            <!-- Fotoğraf Galerisi -->
            <div class="col-lg-7">
                @if($tinyHouse->images->isNotEmpty())
                    <div id="carouselExampleControls" class="carousel slide mb-4" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($tinyHouse->images as $key => $image)
                                <button type="button" data-bs-target="#carouselExampleControls" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key + 1 }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($tinyHouse->images as $key => $image)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ Storage::url($image->image_path) }}" class="d-block w-100" alt="{{ $tinyHouse->title }}" style="height: 350px; object-fit: cover;">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                @else
                    <img class="img-fluid mb-4" src="https://dummyimage.com/600x350/e2e8f0/64748b.jpg?text=Tiny+House" alt="Görsel Yok" style="border-radius: 12px;" />
                @endif
            </div>

            <!-- Ev Bilgileri ve Rezervasyon -->
            <div class="col-lg-5">
                <!-- Başlık ve Fiyat -->
                <div class="mb-4">
                    <h1 class="section-title h2 mb-2">{{ $tinyHouse->title }}</h1>

                    <!-- Yıldız Puanı -->
                    @if($totalReviews > 0)
                        <div class="mb-2">
                            <div class="d-flex align-items-center">
                                <div class="rating me-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= round($averageRating))
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-muted small">
                                    {{ number_format($averageRating, 1) }} / 5 ({{ $totalReviews }} yorum)
                                </span>
                            </div>
                        </div>
                    @else
                        <div class="mb-2">
                            <span class="text-muted small">
                                <i class="far fa-star text-muted me-1"></i>Henüz değerlendirilmemiş
                            </span>
                        </div>
                    @endif

                    <div class="mb-3">
                        <span class="price-tag h5">
                            ₺{{ number_format($tinyHouse->price_per_night, 0) }} / gece
                        </span>
                    </div>
                    <p class="text-muted mb-3">{{ $tinyHouse->description }}</p>
                </div>

                <!-- Ev Özellikleri -->
                <div class="card border-1 mb-4">
                    <div class="card-body p-3">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i>Ev Bilgileri
                        </h6>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted">Konum</small><br>
                                        <span class="fw-medium">{{ $tinyHouse->location }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-users text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted">Kapasite</small><br>
                                        <span class="fw-medium">{{ $tinyHouse->capacity }} kişi</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-user-tie text-muted me-2"></i>
                                    <div>
                                        <small class="text-muted">Ev Sahibi</small><br>
                                        <span class="fw-medium">{{ $tinyHouse->owner->name }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sunulan Olanaklar -->
                <div class="card border-1 mb-4">
                    <div class="card-body p-3">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-check-circle text-success me-2"></i>Olanaklar
                        </h6>
                        <div class="row text-center">
                            <div class="col-4 mb-2">
                                <i class="fas fa-wifi text-primary mb-1"></i>
                                <br><small>WiFi</small>
                            </div>
                            <div class="col-4 mb-2">
                                <i class="fas fa-car text-primary mb-1"></i>
                                <br><small>Otopark</small>
                            </div>
                            <div class="col-4 mb-2">
                                <i class="fas fa-utensils text-primary mb-1"></i>
                                <br><small>Mutfak</small>
                            </div>
                            <div class="col-4 mb-2">
                                <i class="fas fa-tv text-primary mb-1"></i>
                                <br><small>TV</small>
                            </div>
                            <div class="col-4 mb-2">
                                <i class="fas fa-fire text-primary mb-1"></i>
                                <br><small>Şömine</small>
                            </div>
                            <div class="col-4 mb-2">
                                <i class="fas fa-tree text-primary mb-1"></i>
                                <br><small>Doğa</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rezervasyon Formu -->
                <div class="reservation-box">
                    <h6 class="mb-3">
                        <i class="fas fa-calendar-check text-primary me-2"></i>Rezervasyon Yap
                    </h6>
                    <form action="{{ route('reservations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tiny_house_id" value="{{ $tinyHouse->id }}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="check_in" class="form-label small fw-medium">
                                    <i class="fas fa-sign-in-alt text-success me-1"></i>Giriş Tarihi
                                </label>
                                <input type="date" class="form-control" id="check_in" name="check_in" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="check_out" class="form-label small fw-medium">
                                    <i class="fas fa-sign-out-alt text-danger me-1"></i>Çıkış Tarihi
                                </label>
                                <input type="date" class="form-control" id="check_out" name="check_out" required>
                            </div>
                        </div>

                        <div class="alert alert-light border-1 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-info-circle text-primary me-2"></i>
                                <small>Toplam tutar tarih seçiminize göre hesaplanacaktır.</small>
                            </div>
                        </div>

                        <!-- Fiyat Hesaplama Alanı -->
                        <div id="priceCalculation" class="alert alert-success border-1 mb-3" style="display: none;">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="text-muted small">Gece Sayısı</div>
                                    <div class="fw-bold" id="nightCount">-</div>
                                </div>
                                <div class="col-4">
                                    <div class="text-muted small">Gecelik Fiyat</div>
                                    <div class="fw-bold">₺{{ number_format($tinyHouse->price_per_night, 0) }}</div>
                                </div>
                                <div class="col-4">
                                    <div class="text-muted small">Toplam Tutar</div>
                                    <div class="fw-bold text-success" id="totalPrice">₺0</div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Rezervasyon Talebi Gönder
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Yorumlar Bölümü -->
<section class="py-4" style="background-color: #f8fafc;">
    <div class="container px-4">
        <div class="text-center mb-4">
            <h3 class="section-title mb-2">
                <i class="fas fa-comments me-2"></i>Misafir Yorumları
            </h3>
            <p class="text-muted">Bu evde kalan misafirlerimizin deneyimleri</p>
        </div>

        <div class="row">
            @forelse($tinyHouse->reviews as $review)
                <div class="col-lg-6 mb-3">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-user text-muted"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium">{{ $review->user->name }}</h6>
                                    <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <div class="rating">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                        <p class="mb-0 small">{{ $review->comment }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-4">
                        <div class="card border-0 bg-white">
                            <div class="card-body p-4">
                                <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted mb-2">Henüz Yorum Yok</h5>
                                <p class="text-muted small mb-0">Bu ilan için henüz yorum yapılmamış.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('JavaScript başlatıldı');

    // Element seçicileri
    var checkInInput = document.getElementById('check_in');
    var checkOutInput = document.getElementById('check_out');
    var priceDiv = document.getElementById('priceCalculation');
    var nightSpan = document.getElementById('nightCount');
    var totalSpan = document.getElementById('totalPrice');
    var pricePerNight = {{ $tinyHouse->price_per_night }};

    console.log('Elementler:', checkInInput, checkOutInput, priceDiv, nightSpan, totalSpan);
    console.log('Gecelik fiyat:', pricePerNight);

    // Fiyat hesaplama
    function updatePrice() {
        console.log('Fiyat hesaplanıyor...');

        var checkin = checkInInput ? checkInInput.value : '';
        var checkout = checkOutInput ? checkOutInput.value : '';

        console.log('Tarihler:', checkin, checkout);

        if (checkin && checkout) {
            var start = new Date(checkin);
            var end = new Date(checkout);

            if (end > start) {
                var nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                var total = nights * pricePerNight;

                console.log('Hesaplama:', nights, 'gece x', pricePerNight, '=', total);

                if (nightSpan) nightSpan.textContent = nights;
                if (totalSpan) totalSpan.textContent = '₺' + total.toLocaleString('tr-TR');
                if (priceDiv) priceDiv.style.display = 'block';
            } else {
                if (priceDiv) priceDiv.style.display = 'none';
            }
        } else {
            if (priceDiv) priceDiv.style.display = 'none';
        }
    }

    // Event listener'lar
    if (checkInInput) {
        checkInInput.addEventListener('change', function() {
            console.log('Check-in değişti:', this.value);
            if (this.value && checkOutInput) {
                checkOutInput.setAttribute('min', this.value);
            }
            updatePrice();
        });
    }

    if (checkOutInput) {
        checkOutInput.addEventListener('change', function() {
            console.log('Check-out değişti:', this.value);
            updatePrice();
        });
    }

    // Form submit
    var form = document.querySelector('form[action="{{ route('reservations.store') }}"]');
    if (form) {
        var submitBtn = form.querySelector('button[type="submit"]');
        var originalText = submitBtn ? submitBtn.innerHTML : '';

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Form gönderiliyor...');

            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Gönderiliyor...';
            }

            var formData = new FormData(this);
            var csrfToken = document.querySelector('meta[name="csrf-token"]');

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : ''
                }
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                console.log('Cevap:', data);

                if (data.success) {
                    // Başarı mesajı
                    var alert = document.createElement('div');
                    alert.className = 'alert alert-success alert-dismissible fade show';
                    alert.innerHTML = '<i class="fas fa-check-circle me-2"></i>' + data.success +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    form.parentNode.insertBefore(alert, form);

                    // Yönlendirme
                    if (data.redirect) {
                        setTimeout(function() {
                            window.location.href = data.redirect;
                        }, 1500);
                    }
                } else if (data.error) {
                    // Hata mesajı
                    var alert = document.createElement('div');
                    alert.className = 'alert alert-danger alert-dismissible fade show';
                    alert.innerHTML = '<i class="fas fa-times-circle me-2"></i>' + data.error +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                    form.parentNode.insertBefore(alert, form);
                }
            })
            .catch(function(error) {
                console.error('Fetch hatası:', error);
                var alert = document.createElement('div');
                alert.className = 'alert alert-danger alert-dismissible fade show';
                alert.innerHTML = '<i class="fas fa-times-circle me-2"></i>Bir hata oluştu. Lütfen tekrar deneyin.' +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
                form.parentNode.insertBefore(alert, form);
            })
            .finally(function() {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
        });
    }

    // Minimum tarih ayarla
    var today = new Date().toISOString().split('T')[0];
    if (checkInInput) checkInInput.setAttribute('min', today);
    if (checkOutInput) checkOutInput.setAttribute('min', today);

    console.log('JavaScript kurulumu tamamlandı');
});
</script>
@endsection
