@extends('layouts.app')

@section('content')
<div class="card soft-card">
    <div class="card-body p-4">
        <h4 class="mb-3">List User Terdaftar</h4>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Nama</th><th>Email</th><th>No HP</th><th>Alamat</th><th>Tanggal</th></tr></thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->address }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary">Belum ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $users->links() }}</div>
    </div>
</div>
@endsection
