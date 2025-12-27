@extends('layouts.app')

@section('title', 'Kelola User')

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.users') }}" class="nav-link active"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="{{ route('admin.guru.create') }}" class="nav-link"><i class="bi bi-person-plus"></i> Tambah Guru BK</a></li>
    <li><a href="{{ route('admin.notifications.index') }}" class="nav-link"><i class="bi bi-bell"></i> Kelola Notifikasi</a></li>
    <li><a href="{{ route('admin.settings') }}" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
    <li><a href="{{ route('admin.profile') }}" class="nav-link"><i class="bi bi-person"></i> Profile</a></li>
@endsection

@section('content')
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold mb-0">Kelola User</h2>
    </div>
    <form method="GET" action="{{ route('admin.users') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Cari</label>
            <input type="text" class="form-control form-control-sm" name="q" value="{{ request('q') }}" placeholder="Cari nama/email/telepon/NIS/NIP">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Role</label>
            <select class="form-select form-select-sm" name="role">
                <option value="">Semua Role</option>
                <option value="siswa" {{ request('role')=='siswa'?'selected':'' }}>Siswa</option>
                <option value="guru_bk" {{ request('role')=='guru_bk'?'selected':'' }}>Guru BK</option>
                <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Status</label>
            <select class="form-select form-select-sm" name="status">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status')=='active'?'selected':'' }}>Aktif</option>
                <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Nonaktif</option>
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary btn-sm" type="submit" title="Cari">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('q') || request('role') || request('status'))
            <a href="{{ route('admin.users') }}" class="btn btn-outline-secondary btn-sm" title="Reset Filter">
                <i class="bi bi-x-circle"></i> Reset
            </a>
            @endif
        </div>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistik Akun -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <i class="bi bi-people-fill text-primary" style="font-size: 2rem;"></i>
                <h5 class="mt-2 mb-0">Total Akun</h5>
                <h3 class="mt-2 mb-0">{{ $counts['all'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <i class="bi bi-shield-check text-danger" style="font-size: 2rem;"></i>
                <h5 class="mt-2 mb-0">Admin</h5>
                <h3 class="mt-2 mb-0">{{ $counts['admin'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="bi bi-person-badge text-warning" style="font-size: 2rem;"></i>
                <h5 class="mt-2 mb-0">Guru BK</h5>
                <h3 class="mt-2 mb-0">{{ $counts['guru_bk'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="bi bi-person text-success" style="font-size: 2rem;"></i>
                <h5 class="mt-2 mb-0">Siswa</h5>
                <h3 class="mt-2 mb-0">{{ $counts['siswa'] ?? 0 }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Akun -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Daftar Akun</h5>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Role</th>
                    <th>Detail</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $user->username }}</strong>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone_number ?? '-' }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge bg-danger text-uppercase">Admin</span>
                        @elseif($user->role === 'guru_bk')
                            <span class="badge bg-warning text-uppercase">Guru BK</span>
                        @elseif($user->role === 'siswa')
                            <span class="badge bg-success text-uppercase">Siswa</span>
                        @else
                            <span class="badge bg-secondary text-uppercase">{{ $user->role }}</span>
                        @endif
                    </td>
                    <td>
                        @if($user->role === 'siswa' && $user->siswa)
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>{{ $user->siswa->nama_lengkap ?? '-' }}<br>
                                <i class="bi bi-hash me-1"></i>NIS: {{ $user->siswa->nis ?? '-' }}<br>
                                <i class="bi bi-book me-1"></i>{{ $user->siswa->kelas ?? '-' }} - {{ $user->siswa->jurusan ?? '-' }}
                            </small>
                        @elseif($user->role === 'guru_bk' && $user->guruBk)
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>{{ $user->guruBk->nama_lengkap ?? '-' }}<br>
                                <i class="bi bi-hash me-1"></i>NIP: {{ $user->guruBk->nip ?? '-' }}<br>
                                <i class="bi bi-briefcase me-1"></i>{{ $user->guruBk->spesialisasi ?? '-' }}
                            </small>
                        @elseif($user->role === 'admin')
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i>Administrator
                            </small>
                        @else
                            <small class="text-muted">-</small>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if(auth()->id() !== $user->user_id)
                            <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" type="submit" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="bi {{ $user->is_active ? 'bi-x-circle' : 'bi-check-circle' }}"></i>
                                </button>
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->user_id }}" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                            @else
                            <span class="text-muted small">Akun Anda</span>
                            @endif
                        </div>

                        <!-- Modal Konfirmasi Hapus -->
                        @if(auth()->id() !== $user->user_id)
                        <div class="modal fade" id="deleteModal{{ $user->user_id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin menghapus akun <strong>{{ $user->username }}</strong>?</p>
                                        <p class="text-danger small mb-0">Tindakan ini tidak dapat dibatalkan!</p>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-2">Tidak ada data akun</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection


