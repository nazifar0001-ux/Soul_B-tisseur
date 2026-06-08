<?php

namespace App\Services;

use App\Models\Document;
use App\Models\DocumentVersion;
use App\Jobs\ProcessDocumentOCR;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentService
{
    public function upload(UploadedFile $file, array $data)
    {
        return DB::transaction(function () use ($file, $data) {
            $document = Document::create([
                'title' => $data['title'] ?? $file->getClientOriginalName(),
                'folder_id' => $data['folder_id'] ?? null,
                'user_id' => Auth::id(),
                'status' => 'draft',
                'retention_until' => $data['retention_until'] ?? null,
                'metadata' => $data['metadata'] ?? [],
            ]);

            $path = $file->store('documents/' . $document->tenant_id);

            DocumentVersion::create([
                'document_id' => $document->id,
                'user_id' => Auth::id(),
                'version_number' => 1,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'checksum' => hash_file('sha256', $file->getRealPath()),
            ]);

            ProcessDocumentOCR::dispatch($document);

            return $document;
        });
    }

    public function addVersion(Document $document, UploadedFile $file)
    {
        return DB::transaction(function () use ($document, $file) {
            $latestVersion = $document->versions()->latest()->first();
            $versionNumber = $latestVersion ? $latestVersion->version_number + 1 : 1;

            $path = $file->store('documents/' . $document->tenant_id);

            return DocumentVersion::create([
                'document_id' => $document->id,
                'user_id' => Auth::id(),
                'version_number' => $versionNumber,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'checksum' => hash_file('sha256', $file->getRealPath()),
            ]);
        });
    }
}
