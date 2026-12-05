@extends('layouts.app')

@section('title', 'Paket')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="fas fa-box me-2"></i>Kelola Paket
        </h1>
        <a href="{{ route('admin.paket.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Paket
        </a>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Paket Layanan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Outlet</th>
                            <th style="width: 12%">Jenis</th>
                            <th>Nama Paket</th>
                            <th style="width: 12%">Harga</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pakets as $paket)
                        <tr>
                            <td>{{ ($pakets->currentPage() - 1) * $pakets->perPage() + $loop->iteration }}</td>
                            <td>
                                <strong>{{ $paket->outlet->nama }}</strong>
                            </td>
                            <td><span class="badge bg-info">{{ ucfirst($paket->jenis) }}</span></td>
                            <td>{{ $paket->nama_paket }}</td>
                            <td>
                                <span class="text-success fw-bold">
                                    <i class="fas fa-money-bill-wave me-1"></i>Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.paket.edit', $paket) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.paket.destroy', $paket) }}" method="POST" style="display:inline;">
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
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada paket
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($pakets->hasPages())
        <div class="card-footer bg-light">
            {{ $pakets->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
