<h1>Tambah Berita</h1>

<form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <p>Judul</p>
    <input type="text" name="title" required>

    <p>Isi Berita</p>
    <textarea name="content" required></textarea>

    <p>Author</p>
    <input type="text" name="author" required>

    <p>Tanggal Terbit</p>
    <input type="date" name="published_at" required>

    <p>Gambar</p>
    <input type="file" name="image">

    <br><br>

    <button type="submit">Simpan</button>
</form>

<br>

<a href="{{ route('posts.index') }}">Kembali</a>