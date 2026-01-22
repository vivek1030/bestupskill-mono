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
     * Method getPosts
     *
     * @param  int  $limit  [explicite description]
     * @param  int  $page  [explicite description]
     * @param  array  $conditions  [explicite description]
     * @param  bool  $onlyActive  [explicite description]
     * @return void
     */
    public function getPosts(int $limit = 20, int $page = 1, array $conditions = [], bool $onlyActive = true)
    {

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
     * Method getPostBySlug
     *
     * @param  string  $slug  [explicite description]
     * @param  bool  $onlyActive  [explicite description]
     * @return void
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
     * Method getAllCategories
     *
     * @param  $limit  $limit [explicite description]
     * @return void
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
     * Method search
     *
     * @param  string  $term  [explicite description]
     * @param  int  $limit  [explicite description]
     * @param  int  $page  [explicite description]
     * @return void
     */
    public function search(string $term, int $limit = 20, int $page = 1)
    {
        $searchTerm = '%'.strtolower(trim($term)).'%';

        return $this->post
            ->where(function ($query) use ($searchTerm) {
                $query->whereRaw('LOWER(title) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(slug) LIKE ?', [$searchTerm]);
            })
            ->where(Post::IS_ACTIVE, true)
            ->latest()
            ->paginate($limit, ['*'], 'page', $page);
    }
}
