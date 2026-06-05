<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Folder;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with(['user', 'currentVersion'])->latest()->get();
        $folders = Folder::all();
        return view('documents.index', compact('documents', 'folders'));
    }
}
