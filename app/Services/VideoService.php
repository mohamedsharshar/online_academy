<?php

namespace App\Services;

use App\Repositories\VideoRepository;

class VideoService
{
    protected $repository;

    public function __construct(VideoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function create(array $data)
    {
        // Add business logic (e.g. check external URLs)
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