<?php

namespace App\Services;

use App\Repositories\AttachmentRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentService
{
    protected $repository;

    public function __construct(AttachmentRepository $repository)
    {
        $this->repository = $repository;
    }

    public function uploadAndCreate(UploadedFile $file, array $data)
    {
        $disk = 'local';
        $path = $file->store('attachments', $disk);
        
        $data = array_merge($data, [
            'original_name' => $file->getClientOriginalName(),
            'generated_name' => basename($path),
            'extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getClientMimeType(),
            'file_size' => $file->getSize(),
            'disk' => $disk,
            'file_path' => $path,
            'checksum' => md5_file($file->getRealPath()),
        ]);

        return $this->repository->create($data);
    }
}