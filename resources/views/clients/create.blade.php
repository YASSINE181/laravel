<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Client</title>
</head>
<body>

<h1>Ajouter un Client</h1>

<form action="{{ route('clients.store') }}" method="POST">
    @csrf

    <label>Nom :</label>
    <input type="text" name="nom"><br><br>

    <label>Email :</label>
    <input type="email" name="email"><br><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone"><br><br>

    <button type="submit">➕ Ajouter</button>
</form>

<br>
<a href="{{ route('clients.index') }}">⬅ Retour</a>

</body>
</html>