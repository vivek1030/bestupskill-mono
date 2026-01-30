<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\MasterProgrammingLanguage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate {--url= : The base URL to use for the sitemap links}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the sitemap.xml file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Set custom base URL if provided
        if ($baseUrl = $this->option('url')) {
            URL::forceRootUrl($baseUrl);

            if (parse_url($baseUrl, PHP_URL_SCHEME) === 'https') {
                URL::forceScheme('https');
            }
        }

        $this->info('Generating sitemap...');

        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.PHP_EOL;

        // Static Pages
        $staticRoutes = [
            'home',
            'page.about',
            'page.terms',
            'page.privacy',
            'courses',
            'page.playground',
            'blog.index',
            'tools.index',
            'tools.html-tools',
            'tools.markdown-to-html',
            'tools.json-formatter',
            'tools.xml-to-json',
            'tools.csv-to-json',
            'tools.css-tools',
        ];

        foreach ($staticRoutes as $route) {
            $sitemap .= '    <url>'.PHP_EOL;
            $sitemap .= '        <loc>'.htmlspecialchars(route($route)).'</loc>'.PHP_EOL;
            $sitemap .= '        <changefreq>weekly</changefreq>'.PHP_EOL;
            $sitemap .= '        <priority>0.8</priority>'.PHP_EOL;
            $sitemap .= '    </url>'.PHP_EOL;
        }

        // Blog Posts
        $posts = \App\Models\Post::where('is_active', true)->get();

        foreach ($posts as $post) {
            $postUrl = route('blog.show', $post->slug);
            $sitemap .= '    <url>'.PHP_EOL;
            $sitemap .= '        <loc>'.htmlspecialchars($postUrl).'</loc>'.PHP_EOL;
            $sitemap .= '        <lastmod>'.$post->updated_at->toIso8601String().'</lastmod>'.PHP_EOL;
            $sitemap .= '        <changefreq>weekly</changefreq>'.PHP_EOL;
            $sitemap .= '        <priority>0.8</priority>'.PHP_EOL;
            $sitemap .= '    </url>'.PHP_EOL;
        }

        // Dynamic Courses
        $courses = Course::active()->get();

        foreach ($courses as $course) {
            $courseUrl = route('courses.show', $course->getTitleSlug());
            $sitemap .= '    <url>'.PHP_EOL;
            $sitemap .= '        <loc>'.htmlspecialchars($courseUrl).'</loc>'.PHP_EOL;
            $sitemap .= '        <lastmod>'.$course->updated_at->toIso8601String().'</lastmod>'.PHP_EOL;
            $sitemap .= '        <changefreq>weekly</changefreq>'.PHP_EOL;
            $sitemap .= '        <priority>0.9</priority>'.PHP_EOL;
            $sitemap .= '    </url>'.PHP_EOL;

            // Lessons for this course
            $lessons = Lesson::where('course_id', $course->id)->get();
            foreach ($lessons as $lesson) {
                // The app uses $lesson->title directly in routes
                $lessonUrl = route('courses.lesson', [
                    'course' => $course->getTitleSlug(),
                    'lesson' => $lesson->title,
                ]);

                $sitemap .= '    <url>'.PHP_EOL;
                $sitemap .= '        <loc>'.htmlspecialchars($lessonUrl).'</loc>'.PHP_EOL;
                $sitemap .= '        <lastmod>'.$lesson->updated_at->toIso8601String().'</lastmod>'.PHP_EOL;
                $sitemap .= '        <changefreq>monthly</changefreq>'.PHP_EOL;
                $sitemap .= '        <priority>0.7</priority>'.PHP_EOL;
                $sitemap .= '    </url>'.PHP_EOL;
            }
        }

        // Playground Languages
        $languages = MasterProgrammingLanguage::all();

        foreach ($languages as $language) {
            $langUrl = route('page.code', ['slug' => $language->language]);
            $sitemap .= '    <url>'.PHP_EOL;
            $sitemap .= '        <loc>'.htmlspecialchars($langUrl).'</loc>'.PHP_EOL;
            $sitemap .= '        <changefreq>weekly</changefreq>'.PHP_EOL;
            $sitemap .= '        <priority>0.8</priority>'.PHP_EOL;
            $sitemap .= '    </url>'.PHP_EOL;
        }

        $sitemap .= '</urlset>';
        File::put(public_path('sitemap.xml'), $sitemap);

        $this->info('Sitemap generated successfully at public/sitemap.xml');
    }
}
