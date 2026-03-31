@extends('layouts.admin')
@section('title','Modification d\'un membre')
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
                <div class="card-header">Modification d'un membre de Bibiliothèque</div>
                <div class="card-body">
                    <form action="{{ route('membre.update',['id'=> $membre->id])}}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input name="prenom" type="text" class="form-control" id="prenom"
                                placeholder="Ecrire votre prénom" value="{{ $membre->prenom}}">
                            @error('prenom')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input name="nom" type="text" class="form-control" id="nom" placeholder="Ecrire votre nom"
                                value="{{ $membre->nom}}">
                            @error('nom')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input name="telephone" type="text" class="form-control" id="telephone"
                                placeholder="Ecrire votre téléphone" value="{{ $membre->telephone}}">
                            @error('telephone')
                            <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="adresse" class="form-label">Adresse</label>
                            <textarea name="adresse" class="form-control" id="adresse" rows="3">
                            {{ $membre->adresse}}
                            </textarea>
                        </div>
                        <div class="mb-3">
                            <button class="btn btn-warning" type="submit">Mettre à jour</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection