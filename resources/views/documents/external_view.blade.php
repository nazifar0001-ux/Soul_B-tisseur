@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Document Partagé</h5>
                </div>
                <div class="card-body text-center py-5">
                    <i class="bi bi-file-earmark-pdf display-1 text-primary mb-4"></i>
                    <h2>{{ $document->title }}</h2>
                    <p class="text-muted">Partagé par {{ $document->tenant->name }}</p>
                    <hr>
                    <a href="{{ route('share.download', ['token' => $shareLink->token, 'password' => $password]) }}" class="btn btn-lg btn-success">
                        <i class="bi bi-download"></i> Télécharger le document
                    </a>
                </div>
                <div class="card-footer text-muted small">
                    Ce lien expire le : {{ $shareLink->expires_at }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
