@extends('layout')

@section('content')

<div>
    <h2>Détails de la tache</h2>
    <p><strong>ID :</strong> {{ $task->id }}</p>
    <p><strong>Nom de la tache :</strong> {{ $task->nom_tache }}</p>
    <p><strong>Date de la tache :</strong> {{ $task->date_de_la_tache }}</p>
    <p><strong>Statut :</strong> {{ $task->statut ? 'Terminée' : 'En cours' }}</p>

     <a href="{{ route('home') }}" class="btn btn-soft-info">Retour à l'accueil</a>
</div>    

@endsection