@extends('layouts.tenant')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="mb-4">Yorum Yap</h1>
            <p><strong>İlan:</strong> <a href="{{ route('tiny-houses.show', $reservation->tinyHouse) }}">{{ $reservation->tinyHouse->title }}</a></p>
            <p><strong>Konaklama Tarihleri:</strong> {{ $reservation->check_in->format('d/m/Y') }} - {{ $reservation->check_out->format('d/m/Y') }}</p>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="{{ route('tenant.reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="rating" class="form-label">Puanınız</label>
                            <div class="rating">
                                @for ($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}" required/>
                                    <label for="rating-{{ $i }}">&#9733;</label>
                                @endfor
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="comment" class="form-label">Yorumunuz</label>
                            <textarea class="form-control" id="comment" name="comment" rows="5" placeholder="Deneyimlerinizi paylaşın..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Yorumu Gönder</button>
                        <a href="{{ route('tenant.reservations.index') }}" class="btn btn-secondary">İptal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.rating {
    display: inline-block;
    unicode-bidi: bidi-override;
    direction: rtl;
}
.rating > input {
    display: none;
}
.rating > label {
    display: inline-block;
    padding: 5px;
    font-size: 30px;
    color: #ccc;
    cursor: pointer;
}
.rating > label:hover,
.rating > label:hover ~ label,
.rating > input:checked ~ label {
    color: #ffc107;
}
</style>
@endsection
