<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Message</title>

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
        )}

        .container {
            width: 50%;
            margin: 50px auto;
            background: linear-gradient(
        90deg,
        #1a1717 0%,
        #435d63 25%,
        #91b4a4 45%,
        #b0cabf 65%,
        #b6b49fee 85%,
        #d6c6b8be 100%
    );
            padding: 30px;
            border-radius: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        button {
            background: linear-gradient(
        90deg,
        #1a1717 0%,
        #2a3f46 25%,
        #3c6a7a 45%,
        #7ea694 65%,
        #bfa87d 85%,
        #b07a4f 100%
        );
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #a08045a1;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            color: #ccc;
            text-decoration: none;
        }

        .back:hover {
            color: #fff;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Modifier le message</h2>

    <form action="{{ route('messages.update', $message->id) }}" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $message->name }}" placeholder="Nom" required>

        <input type="email" name="email" value="{{ $message->email }}" placeholder="Email" required>

        <input type="text" name="subject" value="{{ $message->subject }}" placeholder="Sujet" required>

        <textarea name="message" rows="5" placeholder="Message" required>{{ $message->message }}</textarea>

        <button type="submit">Mettre à jour</button>
    </form>

    <a href="{{ route('messages.index') }}" class="back">← Retour</a>
</div>

</body>
</html>
