@extends('layouts.owner')

@section('content')
<div class="mb-4">
    <h2 class="section-title mb-2">
        <i class="fas fa-edit me-2"></i>İlan Düzenle
    </h2>
    <p class="text-muted">{{ $tinyHouse->title }} - İlan bilgilerini güncelleyin</p>
</div>

<form action="{{ route('owner.tiny-houses.update', $tinyHouse->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('owner.tiny-houses._form')
</form>
@endsection
