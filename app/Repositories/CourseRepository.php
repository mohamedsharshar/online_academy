<?php

namespace App\Repositories;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Repositories\Interfaces\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CourseRepository implements CourseRepositoryInterface
{
    public function all()
    {
        return Course::all();
    }

    public function find($id)
    {
        return Course::findOrFail($id);
    }

    public function findBySlug(string $slug): ?Course
    {
        return Course::where('slug', $slug)
            ->with(['teacher', 'subject', 'grade', 'category', 'sections.lessons'])
            ->first();
    }

    public function create(array $data)
    {
        return Course::create($data);
    }

    public function update($id, array $data)
    {
        $model = $this->find($id);
        $model->update($data);

        return $model;
    }

    public function delete($id)
    {
        return $this->find($id)->delete();
    }

    /**
     * Get paginated courses for a specific teacher with optional search and status filter.
     */
    public function getTeacherCourses(
        int $teacherId,
        ?string $search = null,
        ?string $status = null,
        int $perPage = 10,
    ): LengthAwarePaginator {
        return Course::byTeacher($teacherId)
            ->withCount('enrollments')
            ->with(['grade', 'subject', 'category'])
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all published courses with eager-loaded relationships.
     */
    public function getPublished(): Collection
    {
        return Course::published()
            ->with(['teacher', 'subject', 'grade', 'category'])
            ->latest()
            ->get();
    }
}