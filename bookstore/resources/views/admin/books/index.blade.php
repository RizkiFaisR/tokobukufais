@extends('layouts.app')

@section('content')
<div class="admin-books-header mb-4">
    <div>
        <h1 class="brand-display mb-2">Books</h1>
        <p class="text-secondary fs-4 mb-0">Katalog koleksi buku</p>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
        <a href="#books-table" class="btn btn-outline-dark">Daftar Buku</a>
        <button class="btn btn-dark" type="button" data-bs-toggle="collapse" data-bs-target="#book-create-drawer" aria-expanded="{{ $errors->any() || old('title') ? 'true' : 'false' }}" aria-controls="book-create-drawer">
            + Tambah Buku
        </button>
    </div>
</div>

<div class="collapse {{ $errors->any() || old('title') ? 'show' : '' }} mb-4" id="book-create-drawer">
    <section class="admin-book-drawer p-4 p-lg-5">
        <div class="admin-book-drawer-header mb-4">
            <div>
                <div class="pill">Tambah Buku Baru</div>
                <h2 class="brand-display mt-3 mb-1">Masukkan data buku</h2>
                <p class="text-secondary mb-0">Bisa upload cover langsung atau pakai URL cover eksternal.</p>
            </div>
            <span class="status-pill">{{ $books->total() }} buku</span>
        </div>

        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="admin-compact-grid">
            @csrf
            <div class="w-4">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-8">
                <label class="form-label fw-semibold">Judul Buku</label>
                <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="Contoh: Atomic Habits">
            </div>
            <div class="w-4">
                <label class="form-label fw-semibold">Penulis</label>
                <input type="text" name="author" value="{{ old('author') }}" class="form-control">
            </div>
            <div class="w-4">
                <label class="form-label fw-semibold">Penerbit</label>
                <input type="text" name="publisher" value="{{ old('publisher') }}" class="form-control">
            </div>
            <div class="w-4">
                <label class="form-label fw-semibold">Tahun Terbit</label>
                <input type="number" name="publish_year" value="{{ old('publish_year') }}" class="form-control">
            </div>
            <div class="w-3">
                <label class="form-label fw-semibold">Harga</label>
                <input type="number" name="price" value="{{ old('price') }}" class="form-control">
            </div>
            <div class="w-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stock" value="{{ old('stock') }}" class="form-control">
            </div>
            <div class="w-6">
                <label class="form-label fw-semibold d-block">Sumber Cover</label>
                <div class="d-flex flex-wrap gap-3 mt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="cover_source" id="create-cover-upload" value="upload" {{ old('cover_source', 'upload') === 'upload' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create-cover-upload">Upload Gambar</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="cover_source" id="create-cover-url" value="url" {{ old('cover_source') === 'url' ? 'checked' : '' }}>
                        <label class="form-check-label" for="create-cover-url">Pakai URL</label>
                    </div>
                </div>
            </div>
            <div class="w-6 js-upload-field" data-group="create" @style(old('cover_source', 'upload') === 'url' ? 'display:none;' : '')>
                <label class="form-label fw-semibold">Upload Cover</label>
                <input type="file" name="cover_image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
            </div>
            <div class="w-6 js-url-field" data-group="create" @style(old('cover_source', 'upload') === 'upload' ? 'display:none;' : '')>
                <label class="form-label fw-semibold">URL Cover</label>
                <input type="url" name="cover_url" value="{{ old('cover_url') }}" class="form-control" placeholder="https://...">
            </div>
            <div class="w-12">
                <label class="form-label fw-semibold">Sinopsis</label>
                <textarea name="synopsis" rows="4" class="form-control">{{ old('synopsis') }}</textarea>
            </div>
            <div class="w-12 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="form-check ms-1">
                    <input type="checkbox" class="form-check-input" id="is_featured" name="is_featured" value="1">
                    <label class="form-check-label" for="is_featured">Tampilkan sebagai buku unggulan</label>
                </div>
                <button class="btn btn-success" type="submit">Simpan Buku</button>
            </div>
        </form>
    </section>
</div>

<section id="books-table" class="admin-books-table-wrap">
    <table class="admin-books-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Cover</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    <td>{{ ($books->currentPage() - 1) * $books->perPage() + $loop->iteration }}</td>
                    <td><img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="admin-book-thumb"></td>
                    <td>
                        <div class="fw-bold fs-5">{{ $book->title }}</div>
                        <div class="small text-secondary mt-1">{{ $book->category->name }}{{ $book->is_featured ? ' • Unggulan' : '' }}</div>
                    </td>
                    <td>{{ $book->author }}</td>
                    <td class="fw-bold fs-5">Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                    <td><span class="admin-stock-pill">{{ $book->stock }}</span></td>
                    <td>
                        <div class="admin-inline-actions">
                            <button class="btn btn-outline-dark btn-sm" data-bs-toggle="collapse" data-bs-target="#edit-book-{{ $book->id }}">Edit</button>
                            <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <tr class="collapse" id="edit-book-{{ $book->id }}">
                    <td colspan="7">
                        <div class="admin-book-drawer p-4 my-3">
                            <div class="admin-book-drawer-header mb-4">
                                <div>
                                    <div class="pill">Edit Buku</div>
                                    <h3 class="brand-display mt-3 mb-1">{{ $book->title }}</h3>
                                    <p class="text-secondary mb-0">Perbarui detail buku, cover, dan status unggulan.</p>
                                </div>
                                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="admin-book-thumb" style="width:72px;height:96px;">
                            </div>

                            <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="admin-compact-grid">
                                @csrf
                                @method('PUT')
                                <div class="w-4">
                                    <label class="form-label fw-semibold">Kategori</label>
                                    <select name="category_id" class="form-select">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" @selected($book->category_id === $category->id)>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="w-8"><label class="form-label fw-semibold">Judul</label><input type="text" name="title" value="{{ $book->title }}" class="form-control"></div>
                                <div class="w-4"><label class="form-label fw-semibold">Penulis</label><input type="text" name="author" value="{{ $book->author }}" class="form-control"></div>
                                <div class="w-4"><label class="form-label fw-semibold">Penerbit</label><input type="text" name="publisher" value="{{ $book->publisher }}" class="form-control"></div>
                                <div class="w-4"><label class="form-label fw-semibold">Tahun</label><input type="number" name="publish_year" value="{{ $book->publish_year }}" class="form-control"></div>
                                <div class="w-3"><label class="form-label fw-semibold">Harga</label><input type="number" name="price" value="{{ $book->price }}" class="form-control"></div>
                                <div class="w-3"><label class="form-label fw-semibold">Stok</label><input type="number" name="stock" value="{{ $book->stock }}" class="form-control"></div>

                                <div class="w-6">
                                    @php($editUsesUrl = \Illuminate\Support\Str::startsWith($book->cover_url, ['http://', 'https://']))
                                    <label class="form-label fw-semibold d-block">Sumber Cover</label>
                                    <div class="d-flex flex-wrap gap-3 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input js-cover-source" type="radio" name="cover_source" id="edit-{{ $book->id }}-upload" value="upload" data-group="edit-{{ $book->id }}" {{ $editUsesUrl ? '' : 'checked' }}>
                                            <label class="form-check-label" for="edit-{{ $book->id }}-upload">Upload Gambar</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input js-cover-source" type="radio" name="cover_source" id="edit-{{ $book->id }}-url" value="url" data-group="edit-{{ $book->id }}" {{ $editUsesUrl ? 'checked' : '' }}>
                                            <label class="form-check-label" for="edit-{{ $book->id }}-url">Pakai URL</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="w-6 js-upload-field" data-group="edit-{{ $book->id }}" @style($editUsesUrl ? 'display:none;' : '')>
                                    <label class="form-label fw-semibold">Upload Cover Baru</label>
                                    <input type="file" name="cover_image" class="form-control" accept="image/png,image/jpeg,image/jpg,image/webp">
                                </div>
                                <div class="w-6 js-url-field" data-group="edit-{{ $book->id }}" @style($editUsesUrl ? '' : 'display:none;')>
                                    <label class="form-label fw-semibold">URL Cover</label>
                                    <input type="url" name="cover_url" value="{{ $editUsesUrl ? $book->cover_url : '' }}" class="form-control" placeholder="https://...">
                                </div>
                                <div class="w-12">
                                    <label class="form-label fw-semibold">Sinopsis</label>
                                    <textarea name="synopsis" rows="4" class="form-control">{{ $book->synopsis }}</textarea>
                                </div>
                                <div class="w-12 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                                    <div class="form-check ms-1">
                                        <input type="checkbox" class="form-check-input" id="featured-{{ $book->id }}" name="is_featured" value="1" @checked($book->is_featured)>
                                        <label class="form-check-label" for="featured-{{ $book->id }}">Tampilkan sebagai buku unggulan</label>
                                    </div>
                                    <button class="btn btn-success btn-sm">Update Buku</button>
                                </div>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state my-4">Belum ada buku.</div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>

<div class="mt-4">{{ $books->links() }}</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleCoverFields = (group, value) => {
            document.querySelectorAll(`.js-upload-field[data-group="${group}"]`).forEach((el) => {
                el.style.display = value === 'upload' ? '' : 'none';
            });
            document.querySelectorAll(`.js-url-field[data-group="${group}"]`).forEach((el) => {
                el.style.display = value === 'url' ? '' : 'none';
            });
        };

        document.querySelectorAll('.js-cover-source').forEach((input) => {
            input.addEventListener('change', function () {
                toggleCoverFields(this.dataset.group, this.value);
            });
        });

        document.querySelectorAll('input[name="cover_source"]').forEach((input) => {
            input.addEventListener('change', function () {
                const group = this.classList.contains('js-cover-source') ? this.dataset.group : 'create';
                toggleCoverFields(group, this.value);
            });
        });
    });
</script>
@endsection

