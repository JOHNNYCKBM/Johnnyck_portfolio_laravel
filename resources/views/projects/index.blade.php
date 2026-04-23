<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Gestion des projets</title>

<style>
/* GLOBAL */
body {
    font-family: 'Segoe UI', sans-serif;
    background:linear-gradient(
        90deg,
        #1a1717 0%,
        #2a3f46 25%,
        #3c6a7a 45%,
        #7ea694 65%,
        #bfa87d 85%,
        #b07a4f 100%
    );
    color: #e2e8f0;
    margin: 0;
    padding: 30px;
}

/* TITRE */
h2 {
    text-align: center;
    color: #ffffff;
    margin-bottom: 20px;
}

/* BOUTON AJOUT */
a.add-btn {
    display: inline-block;
    margin-bottom: 30px;
    background: linear-gradient(135deg, #7ea694, #42db96);
    color: #000;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

/* GRID */
.projects {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
}

/* CARD */
.card {
    background: linear-gradient(
        90deg,
        #1a1717 0%,
        #435d63 25%,
        #91b4a4 45%,
        #b0cabf 65%,
        #b6b49fee 85%,
        #d6c6b8be 100%
    );
    padding: 20px;
    border-radius: 12px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
}

/* TITRE PROJET */
.card h3 {
    color: #ffffff;
}

/* ACTIONS */
.actions {
    margin-top: 15px;
    display: flex;
    gap: 10px;
}

/* BTN */
.btn {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
}

/* MODIFIER */
.btn-edit {
    background: linear-gradient(
        90deg,
        #1a1717 0%,
        #2a3f46 25%,
        #3c6a7a 45%,
        #7ea694 65%,
        #bfa87d 85%,
        #b07a4f 100%
    );
    color: #fffefe;
}

/* DELETE */
.btn-delete {
    background: linear-gradient(
        90deg,
        #1a1717 0%,
        #462e2a 25%,
        #7a403c 45%,
        #e68b7b 65%,
        #bf7d7d 85%,
        #d43f34 100%
    );
    color: #fff;
}
</style>
</head>

<body>

<h2>Gestion des projets</h2>

<a href="{{ route('projects.create') }}" class="add-btn">+ Ajouter un projet</a>

<div class="projects">

    @foreach($projects as $project)
    <div class="card">
        <h3>{{ $project->title }}</h3>

        <div class="actions">
            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-edit">Modifier</a>

            <form action="{{ route('projects.destroy', $project->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete" type="submit">Supprimer</button>
            </form>
        </div>
    </div>
    @endforeach

</div>

</body>
</html>
