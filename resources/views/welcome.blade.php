<h1>TechEvent News</h1>

@foreach($posts as $post)

    <hr>

    <h2>{{ $post->title }}</h2>

    <p>
        Author: {{ $post->author }}
        |
        {{ $post->published_at }}
    </p>

    @if($post->image)
        <img src="{{ asset('storage/'.$post->image) }}"
             width="250">
    @endif

    <p>
        {{ Str::limit($post->content,100) }}
    </p>

    <a href="{{ route('news.detail',$post) }}">
        Baca Selengkapnya
    </a>

@endforeach