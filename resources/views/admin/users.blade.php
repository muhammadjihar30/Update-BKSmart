@extends('layouts.app')

@section('title', 'Kelola User')

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.users') }}" class="nav-link active"><i class="bi bi-people"></i> Kelola User</a></li>
    <li><a href="{{ route('admin.settings') }}" class="nav-link"><i class="bi bi-gear"></i> Pengaturan</a></li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Kelola User</h2>
    <form method="GET" class="d-flex" style="gap: 8px;">
        <input type="text" class="form-control form-control-sm" name="q" value="{{ request('q') }}" placeholder="Cari nama/email/telepon">
        <select class="form-select form-select-sm" name="role">
            <option value="">Semua Role</option>
            <option value="siswa" {{ request('role')=='siswa'?'selected':'' }}>Siswa</option>
            <option value="guru_bk" {{ request('role')=='guru_bk'?'selected':'' }}>Guru BK</option>
            <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
        </select>
        <select class="form-select form-select-sm" name="status">
            <option value="">Semua Status</option>
            <option value="active" {{ request('status')=='active'?'selected':'' }}>Aktif</option>
            <option value="inactive" {{ request('status')=='inactive'?'selected':'' }}>Nonaktif</option>
        </select>
        <button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $i => $user)
                <tr>
                    <td>{{ $users->firstItem() + $i }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge bg-secondary text-uppercase">{{ $user->role }}</span></td>
                    <td>
                        @if($user->is_active)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        @if(auth()->id() !== $user->user_id)
                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
                            @csrf
                            <button class="btn btn-sm {{ $user->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">
                                <i class="bi {{ $user->is_active ? 'bi-x-circle' : 'bi-check-circle' }} me-1"></i>
                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $users->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>
    </div>
</div>
@endsection


