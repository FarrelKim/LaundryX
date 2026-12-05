@extends('layouts.app')

@section('title', 'Notifikasi & Alert')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>
            <i class="fas fa-bell me-2"></i>Notifikasi & Alert
        </h1>
        @if($notifikasi->count() > 0)
        <button class="btn btn-sm btn-outline-primary" id="markAllRead">
            <i class="fas fa-check-double me-2"></i>Tandai Semua Dibaca
        </button>
        @endif
    </div>

    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tipe Notifikasi</label>
                    <select name="tipe" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="belum_bayar" {{ request('tipe') == 'belum_bayar' ? 'selected' : '' }}>
                            Belum Bayar
                        </option>
                        <option value="promo" {{ request('tipe') == 'promo' ? 'selected' : '' }}>
                            Promo
                        </option>
                        <option value="reminder" {{ request('tipe') == 'reminder' ? 'selected' : '' }}>
                            Reminder
                        </option>
                        <option value="batas_waktu" {{ request('tipe') == 'batas_waktu' ? 'selected' : '' }}>
                            Batas Waktu
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Semua --</option>
                        <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>
                            Sudah Dibaca
                        </option>
                        <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>
                            Belum Dibaca
                        </option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Notifikasi List -->
    @forelse($notifikasi as $notif)
    <div class="card mb-3 notification-item {{ $notif->status === 'unread' ? 'border-left-primary' : '' }}" 
         data-id="{{ $notif->id }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div class="grow">
                    <div class="mb-2">
                        @php $tipeInfo = $notif->getTipeInfo(); @endphp
                        <span class="badge bg-{{ $tipeInfo['color'] }} me-2">
                            {{ $tipeInfo['icon'] }} {{ $tipeInfo['label'] }}
                        </span>
                        @if($notif->status === 'unread')
                        <span class="badge bg-warning">
                            <i class="fas fa-exclamation-circle me-1"></i>Belum Dibaca
                        </span>
                        @else
                        <span class="badge bg-success">
                            <i class="fas fa-check-circle me-1"></i>Sudah Dibaca
                        </span>
                        @endif
                    </div>
                    <p class="mb-2 fs-5 fw-bold">{{ $notif->pesan }}</p>
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>{{ $notif->created_at->diffForHumans() }}
                    </small>
                    @if($notif->transaksi)
                    <br>
                    <small class="text-info">
                        <i class="fas fa-receipt me-1"></i>
                        Transaksi: <strong>{{ $notif->transaksi->kode_invoice }}</strong>
                    </small>
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-sm btn-ghost-secondary" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if($notif->status === 'unread')
                        <li>
                            <button class="dropdown-item mark-read-btn" type="button" data-id="{{ $notif->id }}">
                                <i class="fas fa-check me-2"></i>Tandai Dibaca
                            </button>
                        </li>
                        @endif
                        @if($notif->transaksi)
                        <li>
                            <a class="dropdown-item" href="{{ route('kasir.transaksi.show', $notif->transaksi->id) }}">
                                <i class="fas fa-external-link-alt me-2"></i>Lihat Transaksi
                            </a>
                        </li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <button class="dropdown-item text-danger delete-btn" type="button" data-id="{{ $notif->id }}">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="alert alert-info text-center py-5">
        <i class="fas fa-inbox" style="font-size: 2rem; opacity: 0.3;"></i>
        <p class="mt-3 mb-0">Tidak ada notifikasi</p>
    </div>
    @endforelse

    <!-- Pagination -->
    @if($notifikasi->hasPages())
    <div class="d-flex justify-content-center">
        {{ $notifikasi->links() }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Mark as read
    document.querySelectorAll('.mark-read-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            markAsRead(id);
        });
    });

    // Mark all as read
    const markAllReadBtn = document.getElementById('markAllRead');
    if (markAllReadBtn) {
        markAllReadBtn.addEventListener('click', function() {
            fetch('{{ route("admin.notification.mark-all-read") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                location.reload();
            });
        });
    }

    // Delete notification
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            if (confirm('Yakin ingin menghapus notifikasi ini?')) {
                deleteNotification(id);
            }
        });
    });

    function markAsRead(id) {
        fetch(`{{ url('admin/notification') }}/${id}/mark-read`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        }).then(() => {
            location.reload();
        });
    }

    function deleteNotification(id) {
        fetch(`{{ url('admin/notification') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        }).then(() => {
            location.reload();
        });
    }
</script>
@endsection
