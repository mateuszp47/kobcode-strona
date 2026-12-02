@if($post->cover)
    @php($size = \App\Support\ProjectImage::dimensions($post->cover))
    <img class="blog-cover" src="{{ \App\Support\ProjectImage::url($post->cover) }}"
         alt="{{ $post->cover_alt }}"
         @if($size) width="{{ $size['width'] }}" height="{{ $size['height'] }}" @endif
         @if($featured) fetchpriority="high" @else loading="lazy" @endif decoding="async">
@endif
