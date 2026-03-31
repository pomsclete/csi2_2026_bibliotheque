@extends('layouts.admin')
@section('title','Ajouter un membre')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            @if (session('error'))
            <div class="alert alert-danger mb-4">
                {{ session('error') }}
            </div>
            @endif
            <div class="card mb-3">
                <div class="card-header">Enregistrement d'un membre de Bibiliothèque</div>
                <div class="card-body">
                    <form action="{{ route('membre.save')}}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input name="prenom" type="text" class="form-control" id="prenom"
                                placeholder="Ecrire votre prénom">
                            @error('prenom')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input name="nom" type="text" class="form-control" id="nom" placeholder="Ecrire votre nom">
                            @error('nom')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input name="telephone" type="text" class="form-control" id="telephone"
                                placeholder="Ecrire votre téléphone">
                            @error('telephone')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <textarea name="adresse" class="form-control" id="adresse" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-primary" type="submit">Enregistrer</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection