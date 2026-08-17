<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseService
{
    protected CourseRepositoryInterface $repository;

    public function __construct(CourseRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->all();
    }

    public function findById($id)
    {
        return $this->repository->find($id);
    }

    /**
     * Create a new course with file handling and business logic.
     */
    public function storeCourse(
        array $data,
        ?UploadedFile $thumbnail = null,
        ?UploadedFile $cover = null,
    ): Course {
        // Generate slug if not provided
        if (empty($data['slug']) && ! empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Ensure unique slug
        $data['slug'] = $this->ensureUniqueSlug($data['slug']);

        // Handle thumbnail upload
        if ($thumbnail) {
            $data['thumbnail'] = $thumbnail->store('courses/thumbnails', 'public');
        }

        // Handle cover upload
        if ($cover) {
            $data['cover'] = $cover->store('courses/covers', 'public');
        }

        // Set published_at when publishing
        if (isset($data['status']) && $data['status'] === CourseStatus::PUBLISHED->value) {
            $data['published_at'] = now();
        }

        // Handle is_free logic
        if (! empty($data['is_free'])) {
            $data['price'] = 0;
            $data['discount'] = 0;
        }

        return $this->repository->create($data);
    }

    /**
     * Update an existing course with file handling and old file cleanup.
     */
    public function updateCourse(
        Course $course,
        array $data,
        ?UploadedFile $thumbnail = null,
        ?UploadedFile $cover = null,
    ): Course {
        // Handle thumbnail upload with old file cleanup
        if ($thumbnail) {
            $this->deleteFileIfExists($course->thumbnail);
            $data['thumbnail'] = $thumbnail->store('courses/thumbnails', 'public');
        }

        // Handle cover upload with old file cleanup
        if ($cover) {
            $this->deleteFileIfExists($course->cover);
            $data['cover'] = $cover->store('courses/covers', 'public');
        }

        // Set published_at when publishing for the first time
        if (
            isset($data['status'])
            && $data['status'] === CourseStatus::PUBLISHED->value
            && $course->published_at === null
        ) {
            $data['published_at'] = now();
        }

        // Handle is_free logic
        if (! empty($data['is_free'])) {
            $data['price'] = 0;
            $data['discount'] = 0;
        }

        $course->update($data);

        return $course->fresh();
    }

    /**
     * Delete a course and clean up its files.
     */
    public function deleteCourse(Course $course): bool
    {
        $this->deleteFileIfExists($course->thumbnail);
        $this->deleteFileIfExists($course->cover);

        return $course->delete();
    }

    /**
     * Delete a file from storage if it exists.
     */
    private function deleteFileIfExists(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Ensure slug is unique by appending a random suffix if needed.
     */
    private function ensureUniqueSlug(string $slug, ?int $excludeId = null): string
    {
        $query = Course::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        if ($query->exists()) {
            return $slug . '-' . Str::random(4);
        }

        return $slug;
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}