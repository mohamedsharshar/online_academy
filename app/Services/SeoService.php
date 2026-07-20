<?php

namespace App\Services;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\TwitterCard;
use Artesaos\SEOTools\Facades\JsonLd;

class SeoService
{
    /**
     * Set basic SEO meta tags.
     */
    public function setMeta(string $title, string $description, ?string $url = null, ?array $keywords = null, ?string $image = null)
    {
        $url = $url ?? request()->url();

        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical($url);
        if ($keywords) {
            SEOMeta::addKeyword($keywords);
        }

        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl($url);
        OpenGraph::addProperty('type', 'website');
        if ($image) {
            OpenGraph::addImage($image);
        }

        TwitterCard::setTitle($title);
        TwitterCard::setSite('@yourtwitterhandle');
        if ($image) {
            TwitterCard::setImage($image);
        }

        JsonLd::setTitle($title);
        JsonLd::setDescription($description);
        if ($image) {
            JsonLd::addImage($image);
        }
    }

    /**
     * Generate Course Schema.org
     */
    public function generateCourseSchema($course)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $course->title,
            'description' => $course->description ?? $course->title,
            'provider' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'sameAs' => config('app.url')
            ],
        ];

        JsonLd::addValues($schema);
    }

    /**
     * Generate Blog Article Schema.org
     */
    public function generateBlogSchema($blog)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog->title,
            'image' => [
                $blog->image_url ?? config('app.url') . '/default-blog.jpg'
            ],
            'datePublished' => $blog->created_at->toIso8601String(),
            'dateModified' => $blog->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $blog->author->name ?? config('app.name')
            ]
        ];

        JsonLd::addValues($schema);
    }

    /**
     * Generate Breadcrumb Schema.org
     */
    public function generateBreadcrumbSchema(array $breadcrumbs)
    {
        $itemListElement = [];
        $position = 1;

        foreach ($breadcrumbs as $name => $url) {
            $itemListElement[] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $name,
                'item' => $url
            ];
            $position++;
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $itemListElement
        ];

        JsonLd::addValues($schema);
    }
}
