@extends('layout')

@section('content')


<body>
    <h1>Bienvenue sur votre gestionnaire de tâches</h1>
    <p><a href="{{ route('tasks.index') }}">Voir les tâches</a></p>
    <p><a href="{{ route('tasks.create') }}">Créer une nouvelle tâche</a></p>
    <p><a href="{{ route('login') }}">Se connecter</a></p>
    <p><a href="{{ route('index') }}">S'inscrire</a></p>
</body>
@endsection
