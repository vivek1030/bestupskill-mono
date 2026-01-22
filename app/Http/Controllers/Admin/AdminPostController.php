<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

/**
 * AdminPostController
 */
class AdminPostController extends Controller
{
    /**
     * Method index
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function index(Request $request)
    {
        $query = Post::latest();

        if ($request->has('search')) {

            $searchTerm = '%'.strtolower(trim($request->search)).'%';

            $query->where(function ($q) use ($searchTerm) {

                $q->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$searchTerm]);

            });

        }

        $posts = $query->paginate(15);

        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Method create
     *
     * @return void
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Method store
     *
     * @param  Request  $request  [explicite description]
     * @return void
     */
    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',

        ]);

        Post::create([
            Post::TITLE => $request->title,
            Post::SLUG => $request->slug,
            Post::CATEGORY => $request->category,
            Post::DESCRIPTION => $request->description,
            Post::CONTENT => $request->content,
            Post::AUTHOR_ID => auth()->id(),
            Post::IS_ACTIVE => $request->has('is_active'),

        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post created successfully.');
    }

    /**
     * Method edit
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function edit($id)
    {

        $post = Post::findOrFail($id);

        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Method update
     *
     * @param  Request  $request  [explicite description]
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function update(Request $request, $id)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:posts,slug,'.$id,
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'content' => 'required|string',
            'is_active' => 'nullable|boolean',
        ]);

        $post = Post::findOrFail($id);

        $post->update([
            Post::TITLE => $request->title,
            Post::SLUG => $request->slug,
            Post::CATEGORY => $request->category,
            Post::DESCRIPTION => $request->description,
            Post::CONTENT => $request->content,
            Post::AUTHOR_ID => auth()->id(),
            Post::IS_ACTIVE => $request->has('is_active'),
        ]);

        return redirect()->route('admin.posts.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Method toggleStatus
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function toggleStatus($id)
    {
        $post = Post::findOrFail($id);
        $post->update([
            Post::IS_ACTIVE => ! $post->is_active,
        ]);

        return back()->with('success', 'Status updated successfully.');
    }

    /**
     * Method destroy
     *
     * @param  $id  $id [explicite description]
     * @return void
     */
    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }
}
