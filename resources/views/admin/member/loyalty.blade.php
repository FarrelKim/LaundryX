@extends('layouts.app')

@section('title', 'Detail Member & Loyalty')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="mb-4">
        <a href="{{ route('admin.member.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Member Info -->
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="avatar" style="width: 80px; height: 80px; margin: 0 auto; background: #5e72e4; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                            {{ strtoupper(substr($member->nama, 0, 1)) }}
                        </div>
                    </div>
                    <h5>{{ $member->nama }}</h5>
                    <p class="text-muted mb-3">{{ $member->telp }}</p>
                    <p class="text-muted">{{ $member->alamat }}</p>
                </div>
            </div>

            <!-- Tier Info -->
            <div class="card mb-4">
                <div class="card-body">
                    @php $tierInfo = $member->getTierInfo(); @endphp
                    <h6 class="mb-3">Status Member</h6>
                    <div class="text-center mb-3">
                        <span style="font-size: 48px;">{{ $tierInfo['icon'] }}</span>
                        <h5 class="mt-2">{{ $tierInfo['label'] }}</h5>
                    </div>

                    <hr>
                    
                    <p class="mb-1"><strong>Benefit Tier:</strong></p>
                    <ul class="list-unstyled text-sm">
                        <li><i class="fas fa-tag text-success me-2"></i>Diskon: {{ $tierInfo['diskon'] }}%</li>
                        <li><i class="fas fa-star text-warning me-2"></i>Poin Multiplier: {{ $tierInfo['poin_multiplier'] }}x</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Loyalty Points -->
        <div class="col-md-8">
            <!-- Poin Summary -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="fas fa-coins me-2"></i>Saldo Poin
                    </h5>

                    <div class="row text-center">
                        <div class="col-md-6">
                            <h3 class="text-success fw-bold">{{ number_format($member->poin) }}</h3>
                            <p class="text-muted mb-0">Total Poin Tersedia</p>
                        </div>
                        <div class="col-md-6">
                            @php
                                $nextTierPoin = [
                                    'bronze' => 1000,
                                    'silver' => 5000,
                                    'gold' => 10000,
                                    'platinum' => 50000,
                                ];
                                $nextPoin = $nextTierPoin[$member->tier] ?? 1000;
                                $progress = $member->getTierProgress();
                            @endphp
                            <h5 class="text-info">{{ number_format($nextPoin - $member->poin) }}</h5>
                            <p class="text-muted mb-0">Poin sampai tier berikutnya</p>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <small class="text-muted">Progress ke tier berikutnya</small>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $progress }}%" 
                                 aria-valuenow="{{ $progress }}" 
                                 aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <small class="text-muted float-end">{{ round($progress) }}%</small>
                    </div>
                </div>
            </div>

            <!-- Poin History -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Poin
                    </h5>
                </div>
                <div class="card-body p-0">
                    @if($poinHistories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Poin</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($poinHistories as $history)
                                <tr>
                                    <td>{{ $history->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $history->tipe === 'earn' ? 'success' : 'danger' }}">
                                            {{ $history->tipe === 'earn' ? '+ Earn' : '- Redeem' }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-{{ $history->tipe === 'earn' ? 'success' : 'danger' }}">
                                            {{ $history->tipe === 'earn' ? '+' : '-' }}{{ number_format(abs($history->poin)) }}
                                        </strong>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $history->keterangan ?? '-' }}</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-inbox me-2"></i>Belum ada riwayat poin
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
