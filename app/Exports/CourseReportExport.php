<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CourseReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Title',
            'Teacher',
            'Category',
            'Price',
            'Total Enrollments',
        ];
    }

    public function map($course): array
    {
        return [
            $course->id,
            $course->title,
            $course->teacher->name ?? 'N/A',
            $course->category_id,
            $course->price,
            $course->enrollments_count,
        ];
    }
}
