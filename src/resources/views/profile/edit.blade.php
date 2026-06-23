@extends('layouts.tenant')

@section('content')
<div class="container">
    <div class="mb-4">
        <h2 class="section-title mb-2">
            <i class="fas fa-user-edit me-2"></i>Profil Ayarları
        </h2>
        <p class="text-muted">Hesap bilgilerinizi ve güvenlik ayarlarınızı yönetin</p>
    </div>

    @if(session('status') === 'profile-updated')
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>Profil bilgileriniz başarıyla güncellendi.
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="alert alert-success mb-4">
            <i class="fas fa-check-circle me-2"></i>Şifreniz başarıyla güncellendi.
        </div>
    @endif

    @if(session('status') === 'verification-link-sent')
        <div class="alert alert-info mb-4">
            <i class="fas fa-info-circle me-2"></i>E-posta adresinize yeni bir doğrulama bağlantısı gönderildi.
        </div>
    @endif

    <div class="row">
        <!-- Profil Bilgileri -->
        <div class="col-lg-6 mb-4">
            <div class="card border-1">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-user text-primary me-2"></i>Profil Bilgileri
                    </h5>
                    <p class="text-muted small mb-4">Hesap bilgilerinizi ve e-posta adresinizi güncelleyin.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Ad Soyad</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="surname" class="form-label fw-medium">Soyad</label>
                            <input type="text"
                                   class="form-control @error('surname') is-invalid @enderror"
                                   id="surname"
                                   name="surname"
                                   value="{{ old('surname', $user->surname) }}"
                                   required>
                            @error('surname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">E-posta Adresi</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <div class="mt-2">
                                    <div class="alert alert-warning border-0 py-2">
                                        <small>
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            E-posta adresiniz doğrulanmamış.
                                            <button type="button" class="btn btn-link p-0 border-0 text-decoration-underline" onclick="document.getElementById('send-verification').submit();">
                                                Doğrulama e-postası göndermek için tıklayın.
                                            </button>
                                        </small>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Bilgileri Güncelle
                            </button>
                        </div>
                    </form>

                    <!-- E-posta doğrulama formu -->
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </div>

        <!-- Şifre Güncelleme -->
        <div class="col-lg-6 mb-4">
            <div class="card border-1">
                <div class="card-body p-4">
                    <h5 class="card-title mb-3">
                        <i class="fas fa-lock text-warning me-2"></i>Şifre Güncelleme
                    </h5>
                    <p class="text-muted small mb-4">Hesabınızın güvenliği için güçlü bir şifre kullanın.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-medium">Mevcut Şifre</label>
                            <input type="password"
                                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                   id="current_password"
                                   name="current_password"
                                   autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium">Yeni Şifre</label>
                            <input type="password"
                                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-medium">Yeni Şifre (Tekrar)</label>
                            <input type="password"
                                   class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   autocomplete="new-password">
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-key me-2"></i>Şifreyi Güncelle
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hesap Silme -->
        <div class="col-12">
            <div class="card border-danger">
                <div class="card-body p-4">
                    <h5 class="card-title text-danger mb-3">
                        <i class="fas fa-exclamation-triangle me-2"></i>Hesabı Sil
                    </h5>
                    <p class="text-muted small mb-4">
                        Hesabınızı kalıcı olarak silmek istiyorsanız, bu işlem geri alınamaz.
                        Tüm verileriniz ve rezervasyonlarınız kalıcı olarak silinecektir.
                    </p>

                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                        <i class="fas fa-trash me-2"></i>Hesabı Sil
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hesap Silme Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger" id="deleteAccountModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Hesabı Sil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Hesabınızı kalıcı olarak silmek istediğinizden emin misiniz?</p>
                <p class="text-muted small mb-4">
                    Bu işlem geri alınamaz ve tüm verileriniz kalıcı olarak silinecektir.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="mb-3">
                        <label for="password_delete" class="form-label fw-medium">Şifrenizi Onaylayın</label>
                        <input type="password"
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                               id="password_delete"
                               name="password"
                               placeholder="Şifrenizi girin">
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Hesabı Sil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
