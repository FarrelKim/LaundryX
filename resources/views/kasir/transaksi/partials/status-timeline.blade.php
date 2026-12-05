<!-- Status Progress Timeline -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title mb-4">
            <i class="fas fa-tasks me-2"></i>Progres Pengerjaan
        </h5>

        <!-- Progress Bar -->
        <div class="mb-3">
            <div class="progress" style="height: 6px;">
                <div class="progress-bar bg-success" role="progressbar" 
                     style="width: {{ $transaksi->getProgressPercentage() }}%" 
                     aria-valuenow="{{ $transaksi->getProgressPercentage() }}" 
                     aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <small class="text-muted">{{ $transaksi->getProgressPercentage() }}% Selesai</small>
        </div>

        <!-- Status Timeline -->
        <div class="timeline">
            @php
                $statuses = [
                    'menunggu' => ['label' => 'Menunggu', 'icon' => '🆕'],
                    'dalam_antrian' => ['label' => 'Dalam Antrian', 'icon' => '📋'],
                    'sedang_diproses' => ['label' => 'Sedang Diproses', 'icon' => '🔄'],
                    'siap_ambil' => ['label' => 'Siap Ambil', 'icon' => '✅'],
                    'diambil' => ['label' => 'Diambil', 'icon' => '🎉'],
                ];
                $currentOrder = $transaksi->getStatusInfo()['order'] ?? 0;
            @endphp

            @foreach($statuses as $status => $info)
                <div class="timeline-item mb-2">
                    <div class="d-flex align-items-center">
                        <div class="timeline-marker me-3">
                            @if($currentOrder >= $loop->iteration)
                                <span class="badge bg-success p-2">
                                    {{ $info['icon'] }}
                                </span>
                            @else
                                <span class="badge bg-light text-dark p-2" style="border: 2px dashed #ddd;">
                                    {{ $loop->iteration }}
                                </span>
                            @endif
                        </div>
                        <div class="grow" data-flex="1">
                            <p class="mb-0 fw-bold">{{ $info['label'] }}</p>
                            @if($transaksi->status === $status)
                                <small class="text-success">← Status Sekarang</small>
                            @endif
                        </div>
                    </div>
                    @if(!$loop->last)
                        <div style="margin-left: 22px; height: 20px; border-left: 2px {{ $currentOrder > $loop->iteration ? 'solid #28a745' : 'dashed #ddd' }};"></div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Status Update Buttons -->
        @if(count($transaksi->getAvailableNextStatuses()) > 0)
        <hr class="my-3">
        <h6 class="mb-3">Update Status</h6>
        <div class="d-grid gap-2">
            @php
                $allStatuses = [
                    'dalam_antrian' => ['label' => 'Dalam Antrian', 'icon' => '📋'],
                    'sedang_diproses' => ['label' => 'Sedang Diproses', 'icon' => '🔄'],
                    'siap_ambil' => ['label' => 'Siap Ambil', 'icon' => '✅'],
                    'diambil' => ['label' => 'Diambil', 'icon' => '🎉'],
                ];
                $colors = [
                    'dalam_antrian' => 'primary',
                    'sedang_diproses' => 'warning',
                    'siap_ambil' => 'success',
                    'diambil' => 'dark',
                ];
            @endphp
            @foreach($transaksi->getAvailableNextStatuses() as $nextStatus)
                @php
                    $statusInfo = $allStatuses[$nextStatus];
                    $color = $colors[$nextStatus] ?? 'info';
                @endphp
                <form method="POST" action="{{ route('kasir.transaksi.updateStatus', $transaksi) }}" 
                      style="display: inline;">
                    @csrf
                    <input type="hidden" name="status" value="{{ $nextStatus }}">
                    <button type="submit" class="btn btn-{{ $color }} btn-sm w-100">
                        {{ $statusInfo['icon'] }} Ubah ke {{ $statusInfo['label'] }}
                    </button>
                </form>
            @endforeach
        </div>
        @else
        <div class="alert alert-success alert-sm mb-0 mt-3">
            <i class="fas fa-check-circle me-2"></i>Transaksi sudah selesai
        </div>
        @endif
    </div>
</div>

<style>
    .timeline {
        position: relative;
    }

    .timeline-item {
        position: relative;
    }

    .timeline-marker {
        min-width: 50px;
        text-align: center;
    }

    .badge {
        min-width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
</style>
