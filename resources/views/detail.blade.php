<h1>{{ $post->title }}</h1>

<p>
    Author: {{ $post->author }}
    |
    {{ $post->published_at }}
</p>

@if($post->image)
    <img src="{{ asset('storage/'.$post->image) }}"
         width="350">
@endif

<p>
    {{ $post->content }}
</p>

<a href="/">Kembali</a>