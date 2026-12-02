@extends('layout')

@section('title', ($posts->currentPage() > 1 ? 'Blog – strona '.$posts->currentPage() : 'Blog o stronach i oprogramowaniu dla firm').' | KOBCODE')
@section('description', 'Poradniki KOBCODE dla firm o stronach internetowych, aplikacjach webowych, platformach B2B i automatyzacji procesów.'.($posts->currentPage() > 1 ? ' Strona '.$posts->currentPage().'.' : ''))

@section('content')
<section class="wrap section page blog-index">
    <h1>Blog KOBCODE</h1>
    <p class="lead">Strony internetowe, aplikacje webowe i automatyzacja w firmie.</p>

    @if($emptyBlog)
        <p>Wkrótce pojawią się pierwsze artykuły.</p>
    @else
        <div class="blog-grid">
            @foreach($posts as $post)
                <article class="blog-card">
                    @include('blog.cover', ['post' => $post, 'featured' => false])
                    <time datetime="{{ $post->published_at->toAtomString() }}">
                        {{ $post->published_at->setTimezone('Europe/Warsaw')->locale('pl')->translatedFormat('j F Y') }}
                    </time>
                    <h2><a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a></h2>
                    <p>{{ $post->summary }}</p>
                </article>
            @endforeach
        </div>

        @if($posts->hasPages())
            <nav class="blog-pagination" aria-label="Strony bloga">
                @if($posts->previousPageUrl())
                    <a class="text-link" href="{{ $posts->currentPage() === 2 ? route('blog.index') : $posts->previousPageUrl() }}" rel="prev">← Poprzednia</a>
                @endif
                <span>Strona {{ $posts->currentPage() }} z {{ $posts->lastPage() }}</span>
                @if($posts->nextPageUrl())
                    <a class="text-link" href="{{ $posts->nextPageUrl() }}" rel="next">Następna →</a>
                @endif
            </nav>
        @endif
    @endif
</section>
@endsection
