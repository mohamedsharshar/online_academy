<?php

namespace App\Services;

use App\Repositories\LessonRepository;
use App\Repositories\SectionRepository;

class LessonSortingService
{
    protected $lessonRepo;
    protected $sectionRepo;

    public function __construct(LessonRepository $lessonRepo, SectionRepository $sectionRepo)
    {
        $this->lessonRepo = $lessonRepo;
        $this->sectionRepo = $sectionRepo;
    }

    public function reorderLessons(array $orderedIds, $sectionId = null)
    {
        foreach ($orderedIds as $index => $id) {
            $this->lessonRepo->updateSortOrder($id, $index, $sectionId);
        }
    }
    
    public function reorderSections(array $orderedIds)
    {
        foreach ($orderedIds as $index => $id) {
            $this->sectionRepo->update($id, ['sort_order' => $index]);
        }
    }
}