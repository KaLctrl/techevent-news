<h1>Edit Berita</h1>

<form action="{{ route('posts.update',$post) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <p>Judul</p>
    <input type="text" name="title" value="{{ $post->title }}" required>

    <p>Isi Berita</p>
    <textarea name="content" required>{{ $post->content }}</textarea>

    <p>Author</p>
    <input type="text" name="author" value="{{ $post->author }}" required>

    <p>Tanggal Terbit</p>
    <input type="date"
           name="published_at"
           value="{{ $post->published_at }}"
           required>

    <p>Gambar Baru</p>
    <input type="file" name="image">

    <br><br>

    <button type="submit">Update</button>
</form>

<br>

<a href="{{ route('posts.index') }}">Kembali</a>