@extends('layouts.app')

@section('title', 'Outlet')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="fas fa-store me-2"></i>Kelola Outlet
        </h1>
        <a href="{{ route('admin.outlet.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Outlet
        </a>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Outlet
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-atlantis mb-0">
                    <thead>
                        <tr>
                            <th style="width: 5%">No</th>
                            <th>Nama Outlet</th>
                            <th>Bank</th>
                            <th>No. Rekening</th>
                            <th>QRIS</th>
                            <th style="width: 12%">Telepon</th>
                            <th style="width: 15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($outlets as $outlet)
                        <tr>
                            <td>{{ ($outlets->currentPage() - 1) * $outlets->perPage() + $loop->iteration }}</td>
                            <td>
                                <strong>{{ $outlet->nama }}</strong><br>
                                <small class="text-muted">{{ Str::limit($outlet->alamat, 35) }}</small>
                            </td>
                            <td>
                                @if($outlet->bank_name)
                                    <span class="badge bg-info">{{ $outlet->bank_name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($outlet->bank_account_number)
                                    <code>{{ $outlet->bank_account_number }}</code><br>
                                    @if($outlet->bank_account_name)
                                    <small class="text-muted">a.n. {{ $outlet->bank_account_name }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($outlet->qris_qr_url)
                                    <span class="badge bg-success">
                                        <i class="fas fa-qrcode me-1"></i>Ada
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <i class="fas fa-phone me-1"></i>{{ $outlet->tlp }}
                            </td>
                            <td>
                                <a href="{{ route('admin.outlet.edit', $outlet) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.outlet.destroy', $outlet) }}" method="POST" style="display:inline;">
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
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Tidak ada outlet
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($outlets->hasPages())
        <div class="card-footer bg-light">
            {{ $outlets->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>
@endsection
