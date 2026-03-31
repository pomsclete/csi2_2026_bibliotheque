@extends('layouts.admin')
@section('title','Liste des membres')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12 d-flex justify-content-between">
            <h3 class="fs-5 text-gray-700">Liste des membres</h3>
            <a href="{{ route('membre.create')}}" class="btn btn-primary"><i class="fas fa-fw fa-plus"></i> Nouveau</a>
        </div>
    </div>
    <div class="row mt-4">
        {{-- Notification enregistrement réussi --}}
        @if (session('success'))
        <div class="alert alert-success mb-4">
            {{ session('success') }}
        </div>
        @endif
        {{--Error notification--}}
        @if (session('error'))
        <div class="alert alert-danger mb-4">
            {{ session('error') }}
        </div>
        @endif
        {{-- Tableau d'affichage des membres --}}
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Nom complet</th>
                    <th>Telephone</th>
                    <th>Statut</th>
                    <th style="width: 20%;text-align:center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($membres as $membre)
                <tr>
                    <td>{{ $membre->code }}</td>
                    <td>{{ $membre->prenom." ".$membre->nom }}</td>
                    <td>{{ $membre->telephone }}</td>
                    <td>{!! ($membre->statut == 0) ? '<span class="badge bg-success text-white">Actif</span>'
                        : '<span class="badge bg-danger text-white">Bloqué</span>' !!}</td>
                    <td>
                        <a href="{{ route('membre.edit',['id' => $membre->id])}}"
                            class="btn btn-sm btn-warning text-white mr-2"><i class="fas fa-fw fa-edit"></i></a>
                        <form action="{{ route('membre.delete',['id' => $membre->id])}}" method="POST"
                            onsubmit="return confirm('Voulez vous supprimer ?')">
                            @method('DELETE')
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger text-white mr-2"><i
                                    class="fas fa-fw fa-trash"></i></button>
                        </form>
                        <a href="" class="btn btn-sm btn-secondary text-white"><i class="fas fa-fw fa-eye"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Aucun membre n'est enregistré</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection