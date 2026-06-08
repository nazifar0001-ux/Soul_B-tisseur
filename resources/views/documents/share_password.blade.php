@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Accès Protégé</h5>
                </div>
                <div class="card-body">
                    <p>Ce document est protégé par un mot de passe. Veuillez le saisir pour continuer.</p>
                    <form action="{{ route('share.show', $token) }}" method="GET">
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Accéder au document</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
