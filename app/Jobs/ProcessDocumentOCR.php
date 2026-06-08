<?php

namespace App\Jobs;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessDocumentOCR implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(protected Document $document) {}

    public function handle(): void
    {
        // Placeholder for real OCR logic
        // In a real app, we would call an OCR API or library
        $this->document->update([
            'extracted_text' => "Texte extrait simulé pour le document : " . $this->document->title,
            'status' => 'pending'
        ]);
    }
}
