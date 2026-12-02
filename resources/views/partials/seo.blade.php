@php
    $title = html_entity_decode(trim(strip_tags($__env->yieldContent('title', 'Oprogramowanie na zamówienie dla firm — KOBCODE'))), ENT_QUOTES, 'UTF-8');
    $description = html_entity_decode(trim(strip_tags($__env->yieldContent('description', 'Projektujemy aplikacje webowe, automatyzacje, integracje i strony internetowe dla firm z całej Polski. Zobacz realizacje i porozmawiajmy o Twoim projekcie.'))), ENT_QUOTES, 'UTF-8');
    $canonical = $blogCanonical ?? \App\Support\Seo::url(request()->path());
    $shareImage = \App\Support\Seo::url('images/brand/digital-form-960.webp');
    $shareImageAlt = 'KOBCODE — projektowanie i tworzenie oprogramowania';
    $shareImageSize = ['width' => 960, 'height' => 960];
    if (isset($blogPost) && $blogPost->cover) {
        $coverUrl = \App\Support\ProjectImage::url($blogPost->cover);
        $shareImage = str_starts_with($coverUrl, '/') ? \App\Support\Seo::url($coverUrl) : $coverUrl;
        $shareImageAlt = $blogPost->cover_alt;
        $shareImageSize = \App\Support\ProjectImage::dimensions($blogPost->cover);
    }
    $homeUrl = \App\Support\Seo::url();
    $organization = ['@type' => 'Organization', '@id' => $homeUrl.'#organization', 'name' => 'KOBCODE', 'legalName' => 'KOBCODE sp. z o.o.', 'url' => $homeUrl, 'vatID' => 'PL9482601374', 'areaServed' => ['@type' => 'Country', 'name' => 'Polska']];
    if (config('site.email')) $organization['email'] = config('site.email');
    if (config('site.phone')) $organization['telephone'] = config('site.phone');
    $graph = [$organization, ['@type' => 'WebSite', '@id' => $homeUrl.'#website', 'url' => $homeUrl, 'name' => 'KOBCODE', 'inLanguage' => 'pl-PL', 'publisher' => ['@id' => $homeUrl.'#organization']], ['@type' => 'WebPage', '@id' => $canonical.'#webpage', 'url' => $canonical, 'name' => $title, 'description' => $description, 'inLanguage' => 'pl-PL', 'isPartOf' => ['@id' => $homeUrl.'#website']]];
    $service = config('offer')[request()->route()?->getName()] ?? null;
    if ($service) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumbs',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => $homeUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $service['name'], 'item' => $canonical],
            ],
        ];
        $graph[] = ['@type' => 'Service', '@id' => $canonical.'#service', 'name' => $service['name'], 'url' => $canonical, 'description' => $description, 'provider' => ['@id' => $homeUrl.'#organization'], 'areaServed' => ['@type' => 'Country', 'name' => 'Polska']];
    }
    if (request()->routeIs('project') && isset($project)) {
        $graph[] = [
            '@type' => 'BreadcrumbList', '@id' => $canonical.'#breadcrumbs',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => $homeUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Realizacje', 'item' => \App\Support\Seo::url('realizacje')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $project->title, 'item' => $canonical],
            ],
        ];
    }
    if (isset($blogPost)) {
        $graph[] = [
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumbs',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Strona główna', 'item' => $homeUrl],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => \App\Support\Seo::url('blog')],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $blogPost->title, 'item' => $canonical],
            ],
        ];
        $graph[] = [
            '@type' => 'BlogPosting',
            '@id' => $canonical.'#article',
            'mainEntityOfPage' => ['@id' => $canonical.'#webpage'],
            'headline' => $blogPost->title,
            'description' => $description,
            'datePublished' => $blogPost->published_at->toAtomString(),
            'dateModified' => max($blogPost->published_at, $blogPost->updated_at)->toAtomString(),
            'author' => ['@id' => $homeUrl.'#organization'],
            'publisher' => ['@id' => $homeUrl.'#organization'],
            'inLanguage' => 'pl-PL',
            ...($blogPost->cover ? ['image' => $shareImage] : []),
        ];
    }
    $pageIndexable = ! ($emptyBlog ?? false) && config('site.indexable') && (! request()->routeIs('demo.*') || \App\Demo\InstallFlow\DemoAccess::indexable());
    $schema = ['@context' => 'https://schema.org', '@graph' => $graph];
@endphp
<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<meta name="robots" content="{{ $pageIndexable ? 'index,follow,max-image-preview:large' : 'noindex,nofollow' }}">
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="{{ isset($blogPost) ? 'article' : 'website' }}">
@if(isset($blogPost))
<meta property="article:published_time" content="{{ $blogPost->published_at->toAtomString() }}">
<meta property="article:modified_time" content="{{ max($blogPost->published_at, $blogPost->updated_at)->toAtomString() }}">
@endif
<meta property="og:locale" content="pl_PL">
<meta property="og:site_name" content="KOBCODE">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $shareImage }}">
@if($shareImageSize)
<meta property="og:image:width" content="{{ $shareImageSize['width'] }}">
<meta property="og:image:height" content="{{ $shareImageSize['height'] }}">
@endif
<meta property="og:image:alt" content="{{ $shareImageAlt }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $shareImage }}">
<meta name="twitter:image:alt" content="{{ $shareImageAlt }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
