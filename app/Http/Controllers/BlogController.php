<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $page = $request->query('page');
        $url = Seo::url('blog');

        if ($page === '1') {
            return redirect()->to($url, 301);
        }

        abort_if($page !== null && (! is_string($page) || ! preg_match('/^[1-9][0-9]{0,8}$/D', $page)), 404);

        $posts = BlogPost::published()
            ->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(9, ['id', 'slug', 'title', 'summary', 'cover', 'cover_alt', 'published_at']);

        abort_if($posts->currentPage() > $posts->lastPage(), 404);

        return view('blog.index', [
            'posts' => $posts->withPath($url),
            'blogCanonical' => $page === null ? $url : $url.'?page='.$page,
            'emptyBlog' => $posts->total() === 0,
        ]);
    }

    public function show(string $slug): View
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();

        return view('blog.show', ['blogPost' => $post]);
    }
}
