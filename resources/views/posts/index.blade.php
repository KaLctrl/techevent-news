<h1>Data Berita</h1>

<a href="{{ route('posts.create') }}">Tambah Berita</a>

<form method="GET">
    <input type="text" name="search" placeholder="Cari berita...">
    <button>Cari</button>
</form>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Judul</th>
        <th>Author</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>

    @foreach($posts as $post)
    <tr>
        <td>{{ $post->title }}</td>
        <td>{{ $post->author }}</td>
        <td>{{ $post->published_at }}</td>
        <td>
            <a href="{{ route('posts.edit',$post) }}">Edit</a>

            <form action="{{ route('posts.destroy',$post) }}"
                  method="POST"
                  style="display:inline">
                @csrf
                @method('DELETE')

                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

{{ $posts->links() }}