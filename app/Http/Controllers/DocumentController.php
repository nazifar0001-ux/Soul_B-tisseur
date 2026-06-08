<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use App\Services\AuditService;
use App\Services\DocumentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    protected $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    public function index(Request $request)
    {
        if ($request->has('search') && $request->search != '') {
            $query = Document::search($request->search);
        } else {
            $query = Document::with(['user', 'currentVersion']);
        }

        if ($request->has('folder_id')) {
            $query->where('folder_id', $request->folder_id);
        }

        $documents = $query->latest()->get();
        $folders = Folder::all();

        return view('documents.index', compact('documents', 'folders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:51200', // 50MB
            'folder_id' => 'nullable|exists:folders,id',
            'retention_until' => 'nullable|date',
        ]);

        $document = $this->documentService->upload($request->file('file'), $request->all());

        AuditService::log('document_upload', $document);

        return redirect()->route('documents.index')->with('success', 'Document importé avec succès.');
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function approve(Document $document)
    {
        $document->update(['status' => 'approved']);
        AuditService::log('document_approve', $document);
        return back()->with('success', 'Document approuvé.');
    }

    public function reject(Document $document, Request $request)
    {
        $document->update(['status' => 'rejected']);
        AuditService::log('document_reject', $document, ['reason' => $request->reason]);
        return back()->with('success', 'Document rejeté.');
    }

    public function download(Document $document)
    {
        $version = $document->currentVersion;
        AuditService::log('document_download', $document);
        return Storage::download($version->file_path, $document->title . '.' . pathinfo($version->file_path, PATHINFO_EXTENSION));
    }

    public function destroy(Document $document)
    {
        AuditService::log('document_delete', $document);
        $document->delete();
        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }
}
