@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="section-title mb-2">Kullanıcıyı Düzenle</h1>
        <p class="text-muted mb-0">{{ $user->name }} {{ $user->surname }} kullanıcısının bilgilerini düzenleyin.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Geri Dön
    </a>
</div>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.users._form', ['user' => $user])
</form>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.select2-bs5').select2({
            theme: 'bootstrap-5'
        });
    });
</script>
@endpush
