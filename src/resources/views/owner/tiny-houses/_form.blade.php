@if ($errors->any())
    <div class="alert alert-danger mb-4">
        <h6 class="alert-heading">
            <i class="fas fa-exclamation-triangle me-2"></i>Lütfen aşağıdaki hataları düzeltin:
        </h6>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">
            <i class="fas fa-info-circle text-primary me-2"></i>İlan Bilgileri
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="mb-4">
            <label for="title" class="form-label fw-medium">
                <i class="fas fa-tag text-primary me-1"></i>İlan Başlığı
            </label>
            <input type="text"
                   class="form-control @error('title') is-invalid @enderror"
                   id="title"
                   name="title"
                   value="{{ old('title', $tinyHouse->title ?? '') }}"
                   placeholder="Örn: Doğa İçinde Huzurlu Tiny House"
                   required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="form-label fw-medium">
                <i class="fas fa-align-left text-primary me-1"></i>Açıklama
            </label>
            <textarea class="form-control @error('description') is-invalid @enderror"
                      id="description"
                      name="description"
                      rows="5"
                      placeholder="Tiny house'unuzun özelliklerini, konumunu ve sunduğu imkanları detaylı şekilde açıklayın..."
                      required>{{ old('description', $tinyHouse->description ?? '') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="price_per_night" class="form-label fw-medium">
                        <i class="fas fa-lira-sign text-warning me-1"></i>Gecelik Fiyat (₺)
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">₺</span>
                        <input type="number"
                               step="0.01"
                               class="form-control @error('price_per_night') is-invalid @enderror"
                               id="price_per_night"
                               name="price_per_night"
                               value="{{ old('price_per_night', $tinyHouse->price_per_night ?? '') }}"
                               placeholder="500"
                               required>
                        @error('price_per_night')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <small class="form-text text-muted">Günlük kiralama fiyatınızı belirleyin</small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-4">
                    <label for="capacity" class="form-label fw-medium">
                        <i class="fas fa-users text-info me-1"></i>Kapasite (Kişi)
                    </label>
                    <select class="form-control @error('capacity') is-invalid @enderror"
                            id="capacity"
                            name="capacity"
                            required>
                        <option value="">Kapasite Seçin</option>
                        @for($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}" {{ old('capacity', $tinyHouse->capacity ?? '') == $i ? 'selected' : '' }}>
                                {{ $i }} kişi
                            </option>
                        @endfor
                    </select>
                    @error('capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label for="location" class="form-label fw-medium">
                <i class="fas fa-map-marker-alt text-danger me-1"></i>Konum
            </label>
            <input type="text"
                   class="form-control @error('location') is-invalid @enderror"
                   id="location"
                   name="location"
                   value="{{ old('location', $tinyHouse->location ?? '') }}"
                   placeholder="Örn: Sapanca, Sakarya"
                   required>
            @error('location')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">Şehir ve ilçe bilgisini girin</small>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="card-title mb-0">
            <i class="fas fa-camera text-success me-2"></i>Fotoğraflar
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="mb-4">
            <label for="images" class="form-label fw-medium">
                <i class="fas fa-images text-success me-1"></i>İlan Fotoğrafları
            </label>
            <input class="form-control @error('images') is-invalid @enderror"
                   type="file"
                   id="images"
                   name="images[]"
                   multiple
                   accept="image/*">
            @error('images')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <small class="form-text text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Birden fazla fotoğraf seçebilirsiniz. İlk seçilen fotoğraf ana fotoğraf olacaktır. (JPG, PNG, Max: 2MB)
            </small>
        </div>

        @if (isset($tinyHouse) && $tinyHouse->images->count() > 0)
            <div class="mb-3">
                <h6 class="mb-3">
                    <i class="fas fa-image text-primary me-2"></i>Mevcut Fotoğraflar
                </h6>
                <div class="row">
                    @foreach ($tinyHouse->images as $index => $image)
                        <div class="col-lg-3 col-md-4 col-6 mb-3">
                            <div class="position-relative">
                                <img src="{{ Storage::url($image->image_path) }}"
                                     class="img-thumbnail w-100"
                                     alt="Tiny House Fotoğrafı"
                                     style="height: 120px; object-fit: cover;">
                                @if($index === 0)
                                    <span class="position-absolute top-0 start-0 badge bg-primary m-1">
                                        <i class="fas fa-star me-1"></i>Ana Foto
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="alert alert-info border-0">
                    <small>
                        <i class="fas fa-lightbulb me-1"></i>
                        Yeni fotoğraf yüklerseniz, mevcut fotoğraflar değiştirilecektir.
                    </small>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="d-flex justify-content-between mt-4">
    <a href="{{ route('owner.tiny-houses.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Geri Dön
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-2"></i>İlanı Kaydet
    </button>
</div>
