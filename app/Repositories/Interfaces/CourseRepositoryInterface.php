<?php

namespace App\Repositories\Interfaces;

use App\Models\Course;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface CourseRepositoryInterface
{
    public function all();

    public function find($id);

    public function findBySlug(string $slug): ?Course;

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    /**
     * Get courses for a specific teacher with optional filters.
     */
    public function getTeacherCourses(int $teacherId, ?string $search = null, ?string $status = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Get all published courses with eager-loaded relationships.
     */
    public function getPublished(): Collection;
}