<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Messages</title>

    <style>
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
            color: #fff;
            margin: 0;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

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
            margin-bottom: 20px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .header {
            display: flex;
            justify-content: space-between;
        }

        .name {
            font-weight: bold;
            font-size: 18px;
        }

        .email {
            font-size: 13px;
            color: #94a3b8;
        }

        .subject {
            margin-top: 10px;
            color: #b07a4f;
        }

        .message {
            margin-top: 10px;
        }

        .date {
            font-size: 12px;
            color: #94a3b8;
        }

     .actions {
        margin-top: 15px;
        display: flex;
        gap: 10px;
    }
    .btn {
    padding: 6px 10px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
}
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

<div class="container">
    <h1>Dashboard Messages</h1>

    @foreach($messages as $msg)
        <div class="card">

            <div class="header">
                <div>
                    <div class="name">{{ $msg->name }}</div>
                    <div class="email">{{ $msg->email }}</div>
                </div>

                <div class="date">
                    {{ $msg->created_at->format('d M Y H:i') }}
                </div>
            </div>

            @if($msg->subject)
                <div class="subject">Sujet : {{ $msg->subject }}</div>
            @endif

            <div class="message">
                {{ $msg->message }}
            </div>
            <div class="actions">
                <a href="{{ route('messages.edit', $msg->id) }}" class="btn btn-edit">Modifier</a>

                <form action="{{ route('messages.destroy', $msg->id) }}" method="POST">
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

