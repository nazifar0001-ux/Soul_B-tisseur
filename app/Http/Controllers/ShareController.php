<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\ShareLink;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShareController extends Controller
{
    public function store(Request $request, Document $document)
    {
        $request->validate([
            'expires_at' => 'required|date|after:now',
            'password' => 'nullable|string|min:6',
        ]);

        $shareLink = ShareLink::create([
            'document_id' => $document->id,
            'token' => Str::random(32),
            'expires_at' => $request->expires_at,
            'password' => $request->password ? bcrypt($request->password) : null,
        ]);

        AuditService::log('document_share_created', $document, ['share_link_id' => $shareLink->id]);

        return back()->with('success', 'Lien de partage généré : ' . route('share.show', $shareLink->token));
    }

    public function show(Request $request, $token)
    {
        $shareLink = ShareLink::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        if ($shareLink->password) {
            if (!$request->has('password') || !password_verify($request->password, $shareLink->password)) {
                return view('documents.share_password', compact('token'));
            }
        }

        AuditService::log('external_access', $shareLink->document, ['share_link_id' => $shareLink->id]);

        return view('documents.external_view', [
            'document' => $shareLink->document,
            'shareLink' => $shareLink,
            'password' => $request->password
        ]);
    }

    public function download($token, Request $request)
    {
        $shareLink = ShareLink::where('token', $token)
            ->where('expires_at', '>', now())
            ->firstOrFail();

        if ($shareLink->password) {
            if (!$request->has('password') || !password_verify($request->password, $shareLink->password)) {
                abort(403);
            }
        }

        $document = $shareLink->document;
        $version = $document->currentVersion;

        AuditService::log('external_download', $document, ['share_link_id' => $shareLink->id]);

        return \Illuminate\Support\Facades\Storage::download(
            $version->file_path,
            $document->title . '.' . pathinfo($version->file_path, PATHINFO_EXTENSION)
        );
    }
}
