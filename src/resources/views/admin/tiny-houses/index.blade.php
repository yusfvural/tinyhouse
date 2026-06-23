@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="section-title mb-2">İlan Yönetimi</h1>
        <p class="text-muted mb-0">Sistemdeki tüm tiny house ilanlarını buradan yönetebilirsiniz.</p>
    </div>
</div>

<!-- Flash Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- İstatistik Kartları -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon primary me-3">
                    <i class="fas fa-home"></i>
                </div>
                <div>
                    <div class="text-muted small">Toplam İlan</div>
                    <div class="h5 mb-0 fw-bold">{{ $tinyHouses->total() ?? $tinyHouses->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon success me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Aktif İlanlar</div>
                    <div class="h5 mb-0 fw-bold">{{ $tinyHouses->where('is_active', true)->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon warning me-3">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <div class="text-muted small">Onay Bekleyen</div>
                    <div class="h5 mb-0 fw-bold">{{ $tinyHouses->where('is_active', false)->count() }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stats-card">
            <div class="card-body d-flex align-items-center">
                <div class="stats-icon info me-3">
                    <i class="fas fa-lira-sign"></i>
                </div>
                <div>
                    <div class="text-muted small">Ortalama Fiyat</div>
                    <div class="h5 mb-0 fw-bold">₺{{ number_format($tinyHouses->avg('price_per_night') ?? 0, 0) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- İlanlar Tablosu -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>İlan Listesi
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="30%">İlan</th>
                        <th width="20%">Ev Sahibi</th>
                        <th width="15%">Konum</th>
                        <th width="10%">Fiyat/Gece</th>
                        <th width="10%">Durum</th>
                        <th width="10%">İşlemler</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tinyHouses as $house)
                        <tr>
                            <td class="fw-bold text-primary">{{ $house->id }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="house-thumbnail me-3" style="width: 50px; height: 40px;">
                                        @if($house->images->where('is_primary', true)->first())
                                            <img src="{{ asset('storage/' . $house->images->where('is_primary', true)->first()->image_path) }}"
                                                 class="img-fluid rounded"
                                                 alt="{{ $house->title }}"
                                                 style="width: 50px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center h-100">
                                                <i class="fas fa-home text-muted"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ Str::limit($house->title, 30) }}</div>
                                        <small class="text-muted">Kapasite: {{ $house->capacity }} kişi</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                        <i class="fas fa-crown text-warning" style="font-size: 0.8rem;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $house->owner->name }} {{ $house->owner->surname }}</div>
                                        <small class="text-muted">{{ $house->owner->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>{{ $house->location ?? 'Belirtilmemiş' }}
                                </span>
                            </td>
                            <td>
                                <span class="fw-bold text-success">₺{{ number_format($house->price_per_night, 0) }}</span>
                            </td>
                            <td>
                                @if ($house->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-hourglass-half me-1"></i>Onay Bekliyor
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.tiny-houses.edit', $house->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Düzenle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.tiny-houses.destroy', $house->id) }}"
                                          method="POST"
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Sil">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-home fa-3x mb-3"></i>
                                    <h5>İlan bulunamadı</h5>
                                    <p>Henüz hiç tiny house ilanı eklenmemiş.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
@if(method_exists($tinyHouses, 'hasPages') && $tinyHouses->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $tinyHouses->links('vendor.pagination.bootstrap-5') }}
    </div>
@endif

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            pageLength: 25,
            responsive: true,
            columnDefs: [
                { orderable: false, targets: [6] }
            ],
            language: {
                "sDecimal":        ",",
                "sEmptyTable":     "Tabloda herhangi bir veri mevcut değil",
                "sInfo":           "_TOTAL_ kayıttan _START_ - _END_ arasındaki kayıtlar gösteriliyor",
                "sInfoEmpty":      "Kayıt yok",
                "sInfoFiltered":   "(_MAX_ kayıt içerisinden bulunan)",
                "sInfoPostFix":    "",
                "sInfoThousands":  ".",
                "sLengthMenu":     "Sayfada _MENU_ kayıt göster",
                "sLoadingRecords": "Yükleniyor...",
                "sProcessing":     "İşleniyor...",
                "sSearch":         "Ara:",
                "sZeroRecords":    "Eşleşen kayıt bulunamadı",
                "oPaginate": {
                    "sFirst":    "İlk",
                    "sLast":     "Son",
                    "sNext":     "Sonraki",
                    "sPrevious": "Önceki"
                },
                "oAria": {
                    "sSortAscending":  ": artan sütun sıralamasını aktifleştir",
                    "sSortDescending": ": azalan sütun sıralamasını aktifleştir"
                }
            }
        });
    });
</script>
@endpush
