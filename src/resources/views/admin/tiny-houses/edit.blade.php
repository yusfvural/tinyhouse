@extends('layouts.admin')

@section('content')
    <h1 class="mb-4">İlanı Düzenle: {{ $tinyHouse->title }}</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.tiny-houses.update', $tinyHouse->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="title" class="form-label">Başlık</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $tinyHouse->title) }}" required>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Açıklama</label>
                    <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $tinyHouse->description) }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price_per_night" class="form-label">Gecelik Fiyat (₺)</label>
                            <input type="number" step="0.01" class="form-control" id="price_per_night" name="price_per_night" value="{{ old('price_per_night', $tinyHouse->price_per_night) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="capacity" class="form-label">Kapasite (Kişi)</label>
                            <input type="number" class="form-control" id="capacity" name="capacity" value="{{ old('capacity', $tinyHouse->capacity) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Konum</label>
                    <input type="text" class="form-control" id="location" name="location" value="{{ old('location', $tinyHouse->location) }}" required>
                </div>

                <div class="mb-3">
                    <label for="is_active" class="form-label">İlan Durumu (Onay)</label>
                    <select class="form-select" id="is_active" name="is_active" required>
                        <option value="1" @selected(old('is_active', $tinyHouse->is_active))>Aktif (Onaylandı)</option>
                        <option value="0" @selected(!old('is_active', $tinyHouse->is_active))>Pasif (Onaylanmadı)</option>
                    </select>
                </div>


                <button type="submit" class="btn btn-primary">Güncelle</button>
                <a href="{{ route('admin.tiny-houses.index') }}" class="btn btn-secondary">İptal</a>
            </form>
        </div>
    </div>
@endsection
