<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un étudiant</title>
</head>
<body>

<h2>Ajouter un étudiant</h2>

<form action="{{ route('etudiants.store') }}" method="POST">
    @csrf

    <input type="text" name="nom" placeholder="Nom" required>
    <br><br>

    <input type="text" name="prenom" placeholder="Prénom" required>
    <br><br>

    <button type="submit">Ajouter</button>
</form>

</body>
</html>