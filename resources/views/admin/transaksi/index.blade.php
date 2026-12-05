@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="fas fa-receipt me-2"></i>Kelola Transaksi
        </h1>
        <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Transaksi Baru
        </a>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Transaksi
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th style="width: 12%">No Invoice</th>
                            <th>Member</th>
                            <th>Outlet</th>
                            <th style="width: 15%">Tanggal</th>
                            <th style="width: 10%">Status</th>
                            <th style="width: 12%">Pembayaran</th>
                            <th style="width: 12%">Kasir</th>
                            <th style="width: 18%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $transaksi)
                        <tr>
                            <td>
                                <strong>{{ $transaksi->kode_invoice }}</strong>
                            </td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>{{ $transaksi->outlet->nama }}</td>
                            <td>{{ $transaksi->tgl->format('d/m/Y H:i') }}</td>
                            <td>
                                @php $statusInfo = $transaksi->getStatusInfo(); @endphp
                                <span class="badge bg-{{ $statusInfo['color'] ?? 'info' }}">
                                    {{ $statusInfo['icon'] }} {{ $statusInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaksi->dibayar === 'yes' ? 'success' : 'warning' }}">
                                    {{ $transaksi->dibayar === 'yes' ? '✓ Lunas' : '⏳ Belum' }}
                                </span>
                            </td>
                            <td>{{ $transaksi->user->nama }}</td>
                            <td>
                                <a href="{{ route('admin.transaksi.show', $transaksi) }}" class="btn btn-sm btn-info" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.transaksi.edit', $transaksi) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.transaksi.destroy', $transaksi) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada transaksi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transaksis->hasPages())
        <div class="card-footer bg-light">
            {{ $transaksis->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection