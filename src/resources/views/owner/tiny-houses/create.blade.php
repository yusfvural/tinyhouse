@extends('layouts.owner')

@section('content')
<div class="mb-4">
    <h2 class="section-title mb-2">
        <i class="fas fa-plus-circle me-2"></i>Yeni Tiny House İlanı
    </h2>
    <p class="text-muted">Tiny house'unuzun ilanını oluşturun ve kiralama sürecini başlatın</p>
</div>

<form action="{{ route('owner.tiny-houses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('owner.tiny-houses._form')
</form>
@endsection
