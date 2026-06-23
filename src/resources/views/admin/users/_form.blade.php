@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <h6 class="alert-heading"><i class="fas fa-exclamation-circle me-2"></i>Hata!</h6>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Kişisel Bilgiler -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-user me-2"></i>Kişisel Bilgiler
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-medium">
                            <i class="fas fa-user me-1 text-muted"></i>Ad
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name ?? '') }}"
                               placeholder="Adınızı girin"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="surname" class="form-label fw-medium">
                            <i class="fas fa-user me-1 text-muted"></i>Soyad
                            <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('surname') is-invalid @enderror"
                               id="surname"
                               name="surname"
                               value="{{ old('surname', $user->surname ?? '') }}"
                               placeholder="Soyadınızı girin"
                               required>
                        @error('surname')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="email" class="form-label fw-medium">
                            <i class="fas fa-envelope me-1 text-muted"></i>Email Adresi
                            <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email ?? '') }}"
                               placeholder="email@example.com"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Şifre Bilgileri -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-lock me-2"></i>Şifre Bilgileri
                    @if(isset($user))
                        <small class="text-muted">(Değiştirmek istemiyorsanız boş bırakın)</small>
                    @endif
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-medium">
                            <i class="fas fa-key me-1 text-muted"></i>Şifre
                            @if(!isset($user))
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Güçlü bir şifre girin"
                               @if(!isset($user)) required @endif>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @if(!isset($user))
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>En az 8 karakter olmalıdır.
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-medium">
                            <i class="fas fa-key me-1 text-muted"></i>Şifre Tekrarı
                            @if(!isset($user))
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Şifreyi tekrar girin">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rol ve Durum Ayarları -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-cog me-2"></i>Rol ve Durum
                </h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="role" class="form-label fw-medium">
                        <i class="fas fa-user-tag me-1 text-muted"></i>Kullanıcı Rolü
                        <span class="text-danger">*</span>
                    </label>
                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                        <option value="">Rol seçin...</option>
                        <option value="admin" @selected(old('role', $user->role ?? '') == 'admin')>
                            <i class="fas fa-shield-alt"></i> Admin
                        </option>
                        <option value="owner" @selected(old('role', $user->role ?? '') == 'owner')>
                            <i class="fas fa-crown"></i> Ev Sahibi
                        </option>
                        <option value="tenant" @selected(old('role', $user->role ?? '') == 'tenant')>
                            <i class="fas fa-user"></i> Kiracı
                        </option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="is_active" class="form-label fw-medium">
                        <i class="fas fa-toggle-on me-1 text-muted"></i>Hesap Durumu
                        <span class="text-danger">*</span>
                    </label>
                    <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
                        <option value="1" @selected(old('is_active', $user->is_active ?? true) == true)>
                            <i class="fas fa-check"></i> Aktif
                        </option>
                        <option value="0" @selected(old('is_active', $user->is_active ?? true) == false)>
                            <i class="fas fa-times"></i> Pasif
                        </option>
                    </select>
                    @error('is_active')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Bilgi Kutusu -->
                <div class="alert alert-info">
                    <h6 class="alert-heading">
                        <i class="fas fa-info-circle me-2"></i>Bilgi
                    </h6>
                    <small class="mb-0">
                        Pasif kullanıcılar sisteme giriş yapamaz. Admin kullanıcıları tüm yetkilere sahiptir.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Butonları -->
<div class="row mt-4">
    <div class="col-12">
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Kaydet
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Geri Dön
            </a>
        </div>
    </div>
</div>
