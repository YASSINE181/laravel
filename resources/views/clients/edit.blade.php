<!DOCTYPE html>
<html>
<head>
    <title>Modifier Client</title>
</head>
<body>

<h1>Modifier Client</h1>

<form action="{{ route('clients.update', $client->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nom :</label>
    <input type="text" name="nom" value="{{ $client->nom }}"><br><br>

    <label>Email :</label>
    <input type="email" name="email" value="{{ $client->email }}"><br><br>

    <label>Téléphone :</label>
    <input type="text" name="telephone" value="{{ $client->telephone }}"><br><br>

    <button type="submit">✏️ Modifier</button>
</form>

<br>
<a href="{{ route('clients.index') }}">⬅ Retour</a>

</body>
</html>