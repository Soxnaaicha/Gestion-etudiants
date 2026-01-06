<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des étudiants</title>
</head>
<body>

<h1>Liste des étudiants</h1>

<!-- AJOUTER CE LIEN -->
<a href="{{ url('/etudiants/create') }}">➕ Ajouter un étudiant</a>

@if($etudiants->isEmpty())
    <p>Aucun étudiant enregistré.</p>
@else
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Action</th>
        </tr>

       @foreach($etudiants as $etudiant)
    <tr>
        <td>{{ $etudiant->id }}</td>
        <td>{{ $etudiant->nom }}</td>
        <td>{{ $etudiant->prenom }}</td>

        <!-- ICI le bouton Supprimer -->
        <td>
            <form action="/etudiants/{{ $etudiant->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Supprimer cet étudiant ?')">
                   🗑️ Supprimer
                </button>
            </form>
        </td>
    </tr>
@endforeach

</table>
@endif

</body>
</html>