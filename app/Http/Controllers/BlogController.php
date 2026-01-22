<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function getPosts()
    {
        return [
            [
                'id' => 1,
                'title' => 'Getting Started with Laravel 11',
                'slug' => 'getting-started-with-laravel-11',
                'excerpt' => 'Learn the basics of Laravel 11, the latest version of the popular PHP framework. We cover installation, routing, and basic MVC concepts.',
                'content' => '
                    <p>Laravel 11 continues the tradition of making PHP development enjoyable and productive. In this guide, we will walk through the initial setup and explore the new directory structure.</p>
                    <h3>Installation</h3>
                    <p>To create a new Laravel project, simply run:</p>
                    <pre><code class="language-bash">composer create-project laravel/laravel example-app</code></pre>
                    <p>Once installed, you can start the development server using Artisan.</p>
                    <h3>New Features</h3>
                    <p>Laravel 11 introduces a streamlined application structure, limiting the number of default files to keep your project clean.</p>
                ',
                'category' => 'Frameworks',
                'author' => 'Alex Johnson',
                'date' => 'Oct 24, 2025',
                'image' => 'https://placehold.co/800x400/0d9488/ffffff?text=Laravel+11',
                'read_time' => '5 min read',
            ],
            [
                'id' => 2,
                'title' => 'Mastering Tailwind CSS Grid',
                'slug' => 'mastering-tailwind-css-grid',
                'excerpt' => 'A comprehensive guide to building complex layouts using Tailwind CSS Grid utilities. Say goodbye to float and flexbox hacks.',
                'content' => '
                    <p>CSS Grid is a powerful layout system available in modern browsers. Tailwind CSS makes it incredibly easy to use via utility classes.</p>
                    <h3>Basic Grid</h3>
                    <p>Use <code>grid-cols-{n}</code> to define columns.</p>
                    <pre><code class="language-html">&lt;div class="grid grid-cols-3 gap-4"&gt;
  &lt;div&gt;01&lt;/div&gt;
  &lt;div&gt;02&lt;/div&gt;
  &lt;div&gt;03&lt;/div&gt;
&lt;/div&gt;</code></pre>
                    <p>This creates a three-column grid with a gap between elements.</p>
                ',
                'category' => 'Frontend',
                'author' => 'Sarah Chen',
                'date' => 'Nov 02, 2025',
                'image' => 'https://placehold.co/800x400/0f172a/ffffff?text=Tailwind+Grid',
                'read_time' => '8 min read',
            ],
            [
                'id' => 3,
                'title' => 'Why Go is the Future of Backend',
                'slug' => 'why-go-is-the-future-of-backend',
                'excerpt' => 'Explore why Go (Golang) is becoming the go-to language for cloud-native applications, microservices, and high-performance backends.',
                'content' => '
                    <p>Go, designed by Google, offers the performance of C++ with the simplicity of Python. Its built-in concurrency model is a game changer.</p>
                    <h3>Goroutines</h3>
                    <p>Goroutines are lightweight threads managed by the Go runtime.</p>
                    <p>They allow you to handle thousands of concurrent connections with minimal overhead.</p>
                ',
                'category' => 'Backend',
                'author' => 'Mike Ross',
                'date' => 'Nov 15, 2025',
                'image' => 'https://placehold.co/800x400/6366f1/ffffff?text=Go+Lang',
                'read_time' => '6 min read',
            ],
            [
                'id' => 4,
                'title' => 'Understanding React Hooks',
                'slug' => 'understanding-react-hooks',
                'excerpt' => 'Deep dive into useState, useEffect, and custom hooks. Learn how to manage state and side effects in functional components.',
                'content' => '
                    <p>Hooks let you use state and other React features without writing a class.</p>
                    <h3>useState</h3>
                    <p>The most common hook for managing local component state.</p>
                ',
                'category' => 'Frontend',
                'author' => 'Emily White',
                'date' => 'Nov 20, 2025',
                'image' => 'https://placehold.co/800x400/3b82f6/ffffff?text=React+Hooks',
                'read_time' => '10 min read',
            ],
        ];
    }

    public function index(Request $request)
    {
        $posts = collect($this->getPosts());
        $categories = $posts->pluck('category')->unique()->values()->all();

        $currentCategory = $request->query('category');
        $search = $request->query('search');

        // Filter by category
        if ($currentCategory) {
            $posts = $posts->where('category', $currentCategory);
        }

        // Filter by search
        if ($search) {
            $posts = $posts->filter(function ($post) use ($search) {
                return stripos($post['title'], $search) !== false || stripos($post['excerpt'], $search) !== false;
            });
        }

        return view('blog.index', [
            'posts' => $posts,
            'categories' => $categories,
            'currentCategory' => $currentCategory,
        ]);
    }

    public function show($slug)
    {
        $posts = collect($this->getPosts());
        $post = $posts->firstWhere('slug', $slug);

        if (! $post) {
            abort(404);
        }

        $categories = $posts->pluck('category')->unique()->values()->all();

        // Get related posts (same category, excluding current)
        $related = $posts
            ->where('category', $post['category'])
            ->where('id', '!=', $post['id'])
            ->take(2);

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
            'categories' => $categories,
        ]);
    }
}
