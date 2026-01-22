<?php

namespace App\Http\Controllers;

use App\Repositories\PostRepository;
use Illuminate\Http\Request;

/**
 * BlogController
 */
class BlogController extends Controller
{
    protected $postRepository;
    
    /**
     * Method __construct
     *
     * @param PostRepository $postRepository [explicite description]
     *
     * @return void
     */
    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
    }
    
    /**
     * Method index
     *
     * @param Request $request [explicite description]
     *
     * @return void
     */
    public function index(Request $request)
    {
        $currentCategory = $request->query('category');
        $search = $request->query('search');
        $page = $request->query('page', 1);

        if ($search) {
            $posts = $this->postRepository->search($search, 20, $page);
            $posts->appends(['search' => $search]); // Keep search query in pagination links
        } else {
            $conditions = [];
            if ($currentCategory) {
                $conditions['category'] = $currentCategory;
            }
            $posts = $this->postRepository->getPosts(20, $page, $conditions);

            if ($currentCategory) {
                $posts->appends(['category' => $currentCategory]); // Keep category in pagination links
            }
        }

        $categories = $this->postRepository->getAllCategories();

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'currentCategory' => $currentCategory,
        ]);
    }
    
    /**
     * Method show
     *
     * @param $slug $slug [explicite description]
     *
     * @return void
     */
    public function show($slug)
    {
        $post = $this->postRepository->getPostBySlug($slug);

        if (! $post) {
            abort(404);
        }

        $categories = $this->postRepository->getAllCategories();

        // Get related posts (same category, excluding current)
        $related = $this->postRepository->getPosts(5, 1, ['category' => $post->category])
            ->filter(fn ($p) => $p->id !== $post->id)
            ->take(2);

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
            'categories' => $categories,
        ]);
    }
}
