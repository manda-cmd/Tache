<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Voir la tâche</title>
</head>
<body>
    <h1>Détails de la tâche</h1>
    <p><strong>Nom :</strong> {{ $task->nom_tache }}</p>
    <p><strong>Date :</strong> {{ $task->date_de_la_tache }}</p>
    <p><strong>Statut :</strong> {{ $task->statut }}</p>

    <p><a href="{{ route('tasks.edit', $task) }}">Éditer</a> | <a href="{{ route('tasks.index') }}">Retour</a></p>
</body>
</html>
