<?php

namespace App\Services;

use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseService
{
    protected $repository;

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
     * Create a new course with optional thumbnail and cover images.
     *
     * @param  array        $data
     * @param  mixed|null   $thumbnail  Livewire TemporaryUploadedFile
     * @param  mixed|null   $cover      Livewire TemporaryUploadedFile
     * @return Course
     */
    public function createCourse(array $data, $thumbnail = null, $cover = null): Course
    {
        // Auto-generate slug if missing
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Set published_at timestamp when the course is published
        if (isset($data['status']) && $data['status'] === 'published') {
            $data['published_at'] = now();
        }

        // Store thumbnail image
        if ($thumbnail) {
            $data['thumbnail'] = $thumbnail->store('courses/thumbnails', 'public');
        }

        // Store cover image
        if ($cover) {
            $data['cover'] = $cover->store('courses/covers', 'public');
        }

        return Course::create($data);
    }

    /**
     * Update an existing course, replacing images if new ones are uploaded.
     *
     * @param  Course       $course
     * @param  array        $data
     * @param  mixed|null   $thumbnail
     * @param  mixed|null   $cover
     * @return Course
     */
    public function updateCourse(Course $course, array $data, $thumbnail = null, $cover = null): Course
    {
        // Set published_at only if transitioning to published for the first time
        if (isset($data['status']) && $data['status'] === 'published' && empty($course->published_at)) {
            $data['published_at'] = now();
        }

        // Replace thumbnail: delete old, store new
        if ($thumbnail) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $data['thumbnail'] = $thumbnail->store('courses/thumbnails', 'public');
        }

        // Replace cover: delete old, store new
        if ($cover) {
            if ($course->cover) {
                Storage::disk('public')->delete($course->cover);
            }
            $data['cover'] = $cover->store('courses/covers', 'public');
        }

        $course->update($data);

        return $course->fresh();
    }

    /**
     * Delete a course and its associated images.
     *
     * @param  Course $course
     * @return bool
     */
    public function deleteCourse(Course $course): bool
    {
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        if ($course->cover) {
            Storage::disk('public')->delete($course->cover);
        }

        return $course->delete();
    }

    // ── Legacy compatibility methods ──────────────────────────────────────

    public function create(array $data)
    {
        if (isset($data['name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }
        if (isset($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        return $this->repository->create($data);
    }

    public function update($id, array $data)
    {
        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}