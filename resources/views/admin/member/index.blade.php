@extends('layouts.app')

@section('title', 'Kelola Member')

@section('content')
<div class="container-fluid p-0">
    
    <div class="bg-white border-bottom px-4 py-3 mb-4">
        <div class="row align-items-center">
            <div class="col-md-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item small"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item small active">Member</li>
                    </ol>
                </nav>
                <h3 class="fw-bold mb-0">Kelola Member</h3>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('admin.member.create') }}" class="btn btn-primary px-4 shadow-sm mt-2 mt-md-0">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Member Baru
                </a>
            </div>
        </div>
    </div>

    <div class="px-4">
        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center">
                            <div class="icon-shape bg-soft-primary text-primary rounded-3 p-3 me-3">
                                <i class="fas fa-users fa-lg"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Total Member</small>
                                <h4 class="fw-bold mb-0">{{ $members->total() }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 border-0">
                <div class="row align-items-center">
                    <div class="col">
                        <h5 class="fw-bold mb-0">Daftar Member Aktif</h5>
                    </div>
                    <div class="col-auto">
                        <form action="" method="GET" class="d-flex">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control bg-light border-start-0 ps-0" 
                                       placeholder="Cari member..." value="{{ request('search') }}" style="width: 250px;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 border-0">NO</th>
                            <th class="border-0">INFO MEMBER</th>
                            <th class="border-0">TELEPON</th>
                            <th class="border-0">TIER & STATUS</th>
                            <th class="border-0">TOTAL POIN</th>
                            <th class="text-end pe-4 border-0">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                        <tr>
                            <td class="ps-4 text-muted small">{{ ($members->currentPage() - 1) * $members->perPage() + $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-primary-soft text-primary me-3">
                                        {{ strtoupper(substr($member->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0">{{ $member->nama }}</div>
                                        <code class="small text-muted">ID-{{ str_pad($member->id, 5, '0', STR_PAD_LEFT) }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small"><i class="fas fa-phone-alt me-2 text-muted"></i>{{ $member->telp }}</div>
                            </td>
                            <td>
                                @php $tierInfo = $member->getTierInfo(); @endphp
                                <span class="badge badge-custom bg-soft-info text-info">
                                    <span class="me-1">{{ $tierInfo['icon'] }}</span> {{ $tierInfo['label'] }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-bold text-success">
                                    <i class="fas fa-coins me-1"></i> {{ number_format($member->poin) }}
                                </div>
                            </td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <li><a class="dropdown-item" href="{{ route('admin.member.loyalty', $member) }}"><i class="fas fa-gift me-2 text-info"></i> Loyalty</a></li>
                                        <li><a class="dropdown-item" href="{{ route('admin.member.edit', $member) }}"><i class="fas fa-edit me-2 text-warning"></i> Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button class="dropdown-item text-danger" onclick="if(confirm('Hapus member?')) { document.getElementById('delete-{{ $member->id }}').submit(); }">
                                                <i class="fas fa-trash me-2"></i> Hapus
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                                <form id="delete-{{ $member->id }}" action="{{ route('admin.member.destroy', $member) }}" method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-user-slash fa-3x text-light mb-3"></i>
                                    <p class="text-muted">Tidak ada data member ditemukan.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($members->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                <div class="row align-items-center">
                    <div class="col-md-6 text-muted small">
                        Menampilkan <strong>{{ $members->firstItem() }}</strong> - <strong>{{ $members->lastItem() }}</strong> dari <strong>{{ $members->total() }}</strong> member
                    </div>
                    <div class="col-md-6 d-flex justify-content-md-end">
                        {{ $members->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Full Height & Fluid Adjustments */
    body { background-color: #f8f9fa; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1); }
    .bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
    .primary-soft { background-color: #eef2ff; }
    
    /* Avatar Styling */
    .avatar-circle {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 600;
        font-size: 0.85rem;
    }

    /* Table Improvements */
    .table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        color: #6c757d;
    }
    
    .badge-custom {
        padding: 0.5em 1em;
        font-weight: 500;
        border-radius: 6px;
    }

    /* Icon Shape */
    .icon-shape {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Card & Shadow */
    .card { border-radius: 10px; }
    .shadow-sm { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important; }
</style>
@endsection