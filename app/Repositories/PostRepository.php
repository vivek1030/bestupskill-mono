<?php

namespace App\Repositories;

use App\Models\Post;

/**
 * PostRepository
 */
class PostRepository
{
    protected $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    /**
     * Get posts with optional pagination and conditions
     *
     * @param  int  $limit  Number of posts per page
     * @param  int  $page  Page number (for offset calculation)
     * @param  array  $conditions  Optional where conditions ['column' => 'value']
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getPosts(int $limit = 20, int $page = 1, array $conditions = [], bool $onlyActive = true)
    {
        // Note: When using paginate(), the $page argument is automatically handled by Laravel's paginator
        // via the request query string '?page=X'. However, since we are accepting $page here,
        // we can force the current page.

        $query = $this->post->latest();

        // Apply conditions
        if (! empty($conditions)) {
            foreach ($conditions as $column => $value) {
                $query->where($column, $value);
            }
        }

        // Apply active filter if requested
        if ($onlyActive) {
            $query->where(Post::IS_ACTIVE, true);
        }

        return $query->paginate($limit, ['*'], 'page', $page);
    }

    /**
     * Get a single post by its ID
     *
     * @return Post|null
     */
    public function getPostById(int $id)
    {
        return $this->post->find($id);
    }

    /**
     * Get a single post by its slug
     *
     * @return Post|null
     */
    public function getPostBySlug(string $slug, bool $onlyActive = true)
    {
        $query = $this->post->where(Post::SLUG, $slug);

        if ($onlyActive) {
            $query->where(Post::IS_ACTIVE, true);
        }

        return $query->first();
    }

    /**
     * Get all unique categories
     *
     * @param  int|null  $limit
     * @return \Illuminate\Support\Collection
     */
    public function getAllCategories($limit = null)
    {
        $query = $this->post
            ->distinct()
            ->orderBy(Post::CATEGORY);

        if ($limit) {
            $query->limit($limit);
        }

        return $query->pluck(Post::CATEGORY);
    }

    /**
     * Search posts by title or content
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function search(string $term, int $limit = 20, int $page = 1)
    {
        return $this->post
            ->where(function ($query) use ($term) {
                $query->where(Post::TITLE, 'LIKE', '%'.$term.'%')
                    ->orWhere(Post::SLUG, 'LIKE', '%'.$term.'%');
            })
            ->where(Post::IS_ACTIVE, true)
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);
    }
}
