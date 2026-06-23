@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="section-title mb-2">Rezervasyon Yönetimi</h1>
        <p class="text-muted mb-0">Sistemdeki tüm rezervasyonları buradan yönetebilirsiniz.</p>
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
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <div class="text-muted small">Toplam Rezervasyon</div>
                    <div class="h5 mb-0 fw-bold">{{ $reservations->total() ?? $reservations->count() }}</div>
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
                    <div class="text-muted small">Onaylanmış</div>
                    <div class="h5 mb-0 fw-bold">{{ $reservations->where('status', 'confirmed')->count() }}</div>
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
                    <div class="text-muted small">Bekleyen</div>
                    <div class="h5 mb-0 fw-bold">{{ $reservations->where('status', 'pending')->count() }}</div>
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
                    <div class="text-muted small">Toplam Gelir</div>
                    <div class="h5 mb-0 fw-bold">₺{{ number_format($reservations->sum('total_price') ?? 0, 0) }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rezervasyonlar Tablosu -->
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="fas fa-list me-2"></i>Rezervasyon Listesi
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="25%">Ev ve Müşteri</th>
                        <th width="20%">Tarih Aralığı</th>
                        <th width="15%">Toplam Fiyat</th>
                        <th width="15%">Durum</th>
                        <th width="15%">Ödeme</th>
                        <th width="5%">İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td class="fw-bold text-primary">{{ $reservation->id }}</td>
                            <td>
                                <div class="mb-2">
                                    <div class="fw-medium small text-primary">
                                        <i class="fas fa-home me-1"></i>{{ Str::limit($reservation->tinyHouse->title, 25) }}
                                    </div>
                                </div>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                        <i class="fas fa-user text-muted" style="font-size: 0.7rem;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium small">{{ $reservation->user->name }} {{ $reservation->user->surname }}</div>
                                        <small class="text-muted">{{ $reservation->user->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <div class="fw-medium text-success small">
                                        <i class="fas fa-calendar me-1"></i>{{ $reservation->check_in->format('d.m.Y') }}
                                    </div>
                                    <div class="text-muted" style="font-size: 0.7rem;">-</div>
                                    <div class="fw-medium text-danger small">
                                        <i class="fas fa-calendar me-1"></i>{{ $reservation->check_out->format('d.m.Y') }}
                                    </div>
                                    <small class="text-muted">
                                        ({{ $reservation->check_in->diffInDays($reservation->check_out) }} gece)
                                    </small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">₺{{ number_format($reservation->total_price, 0) }}</span>
                            </td>
                            <td>
                                @if($reservation->status === 'confirmed')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Onaylandı
                                    </span>
                                @elseif($reservation->status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-hourglass-half me-1"></i>Bekleyen
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>İptal
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($reservation->payment_status === 'paid')
                                    <span class="badge bg-success">
                                        <i class="fas fa-credit-card me-1"></i>Ödendi
                                    </span>
                                @elseif($reservation->payment_status === 'pending')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Bekleyen
                                    </span>
                                @else
                                    <span class="badge bg-info">
                                        <i class="fas fa-undo me-1"></i>İade
                                    </span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.reservations.destroy', $reservation->id) }}"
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
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                                    <h5>Rezervasyon bulunamadı</h5>
                                    <p>Henüz hiç rezervasyon yapılmamış.</p>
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
@if(method_exists($reservations, 'hasPages') && $reservations->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $reservations->links('vendor.pagination.bootstrap-5') }}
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
