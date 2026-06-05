@extends('layouts.app')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Racine</a></li>
                <li class="breadcrumb-item active" aria-current="page">Documents récents</li>
            </ol>
        </nav>
    </div>
    <div class="col-md-6 text-end">
        <div class="input-group mb-3 w-50 ms-auto">
            <input type="text" class="form-control form-control-sm" placeholder="Rechercher...">
            <button class="btn btn-outline-secondary btn-sm" type="button"><i class="bi bi-search"></i></button>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nom</th>
                    <th>Status</th>
                    <th>Auteur</th>
                    <th>Dernière modification</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents ?? [] as $doc)
                <tr>
                    <td>
                        <i class="bi bi-file-earmark-text text-primary me-2"></i>
                        {{ $doc->title }}
                    </td>
                    <td>
                        @php
                            $statusClass = [
                                'draft' => 'bg-secondary',
                                'pending' => 'bg-warning text-dark',
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger'
                            ][$doc->status] ?? 'bg-info';
                        @endphp
                        <span class="badge {{ $statusClass }}">{{ ucfirst($doc->status) }}</span>
                        @if($doc->is_signed)
                        <span class="badge bg-dark ms-1"><i class="bi bi-patch-check"></i> Signé</span>
                        @endif
                    </td>
                    <td>{{ $doc->user->name ?? 'Inconnu' }}</td>
                    <td>{{ $doc->updated_at->diffForHumans() }}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></button>
                        <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i></button>
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                        Aucun document trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadModalLabel">Importer un document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre du document</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="file" class="form-label">Fichier</label>
                        <input type="file" class="form-control" id="file" name="file" required>
                    </div>
                    <div class="mb-3">
                        <label for="folder_id" class="form-label">Dossier de destination</label>
                        <select class="form-select" id="folder_id" name="folder_id">
                            <option value="">Racine</option>
                            @foreach($folders ?? [] as $folder)
                                <option value="{{ $folder->id }}">{{ $folder->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="retention" class="form-label">Date de rétention légale</label>
                        <input type="date" class="form-control" id="retention" name="retention_until">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Démarrer l'import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
