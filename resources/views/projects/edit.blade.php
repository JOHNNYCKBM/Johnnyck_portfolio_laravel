<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Messages</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(
        90deg,
        #1a1717 0%,
        #2a3f46 25%,
        #3c6a7a 45%,
        #7ea694 65%,
        #bfa87d 85%,
        #b07a4f 100%
    );
            color: #fff;
            margin: 0;
        }
        form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  max-width: 500px;
  margin: auto;
}

input,
select,
textarea,
button {
  padding: 0.75rem;
  font-size: 1rem;
  border-radius: 8px;
  border: 1px solid #ccc;
}

button {
  background-color: #bfa87d;
  color: white;
  border: none;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #b07a4f;
}

    </style>
</head>
<body>
    <center><h2>Modifier projet</h2></center>

    <form action="{{ route('projects.update', $project->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="title" placeholder="Titre" value="{{ $project->title }}"><br>
        <textarea name="description" placeholder="Description">{{ $project->description }}</textarea><br>
        <input type="text" name="tech" placeholder="HTML,CSS,PHP" value="{{ $project->tech }}"><br>
        <input type="text" name="github" placeholder="GitHub" value="{{ $project->github }}"><br>
        <input type="text" name="demo" placeholder="Demo" value="{{ $project->demo }}"><br>

        <button type="submit">Mettre à jour</button>
    </form>
</body>
</html>
