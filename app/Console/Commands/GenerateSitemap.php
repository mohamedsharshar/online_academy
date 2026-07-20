<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use App\Models\Course;
// use App\Models\Blog; // Assuming blog model exists or will exist

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the XML sitemap for SEO';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Generating sitemap...');

        $baseUrl = config('app.url');
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Add static routes
        $staticRoutes = [
            '/',
            '/about',
            '/courses',
            '/teachers',
            '/pricing',
            '/faq',
            '/contact'
        ];

        foreach ($staticRoutes as $route) {
            $xml .= '<url>';
            $xml .= '<loc>' . $baseUrl . $route . '</loc>';
            $xml .= '<lastmod>' . now()->toAtomString() . '</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>' . ($route === '/' ? '1.0' : '0.8') . '</priority>';
            $xml .= '</url>';
        }

        // Add dynamic routes (Courses)
        // Check if Course model exists and has table
        if (class_exists(Course::class)) {
            try {
                $courses = Course::all();
                foreach ($courses as $course) {
                    $xml .= '<url>';
                    // Assuming course details route follows /courses/{id} or /courses/{slug}
                    $slug = $course->slug ?? $course->id;
                    $xml .= '<loc>' . $baseUrl . '/courses/' . $slug . '</loc>';
                    $xml .= '<lastmod>' . $course->updated_at->toAtomString() . '</lastmod>';
                    $xml .= '<changefreq>monthly</changefreq>';
                    $xml .= '<priority>0.7</priority>';
                    $xml .= '</url>';
                }
            } catch (\Exception $e) {
                $this->warn('Could not fetch courses: ' . $e->getMessage());
            }
        }

        $xml .= '</urlset>';

        $path = public_path('sitemap.xml');
        File::put($path, $xml);

        $this->info("Sitemap generated successfully at: {$path}");
        return Command::SUCCESS;
    }
}
