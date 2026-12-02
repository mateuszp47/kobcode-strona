@extends('layout')

@section('title', $blogPost->seo_title ?: $blogPost->title.' | KOBCODE')
@section('description', $blogPost->seo_description ?: $blogPost->summary)

@section('content')
<article class="wrap section blog-article">
    <nav class="case-breadcrumbs" aria-label="Ścieżka nawigacji">
        <a href="{{ route('home') }}">Strona główna</a> <span aria-hidden="true">/</span>
        <a href="{{ route('blog.index') }}">Blog</a> <span aria-hidden="true">/</span>
        <span aria-current="page">{{ $blogPost->title }}</span>
    </nav>

    <header>
        <time datetime="{{ $blogPost->published_at->toAtomString() }}">
            {{ $blogPost->published_at->setTimezone('Europe/Warsaw')->locale('pl')->translatedFormat('j F Y') }}
        </time>
        <h1>{{ $blogPost->title }}</h1>
        <p class="lead">{{ $blogPost->summary }}</p>
    </header>

    @include('blog.cover', ['post' => $blogPost, 'featured' => true])

    <div class="blog-copy">
        {!! \App\Support\ProjectContent::html($blogPost->body, articleHeadings: true) !!}
    </div>

    <a class="text-link" href="{{ route('blog.index') }}">← Wszystkie wpisy</a>
</article>
@endsection
