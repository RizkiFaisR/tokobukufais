@extends('layouts.app')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card soft-card">
            <div class="card-body p-4">
                <h4>Tambah Kategori</h4>
                <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-3 mt-1">
                    @csrf
                    <div class="col-12">
                        <label class="form-label">Nama Kategori</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="4" class="form-control"></textarea>
                    </div>
                    <div class="col-12 d-grid">
                        <button class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card soft-card">
            <div class="card-body p-4">
                <h4>Daftar Kategori</h4>
                <div class="table-responsive mt-3">
                    <table class="table align-middle">
                        <thead><tr><th>Nama</th><th>Jumlah Buku</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->books_count }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-dark" data-bs-toggle="collapse" data-bs-target="#edit-category-{{ $category->id }}">Edit</button>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                <tr class="collapse" id="edit-category-{{ $category->id }}">
                                    <td colspan="4">
                                        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="row g-2">
                                            @csrf
                                            @method('PUT')
                                            <div class="col-md-4"><input type="text" name="name" value="{{ $category->name }}" class="form-control"></div>
                                            <div class="col-md-6"><input type="text" name="description" value="{{ $category->description }}" class="form-control"></div>
                                            <div class="col-md-2 d-grid"><button class="btn btn-success btn-sm">Update</button></div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary">Belum ada kategori.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div>{{ $categories->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
