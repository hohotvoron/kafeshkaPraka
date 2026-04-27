<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pra 8</title>
</head>
<body>
    <h1>{{ $user->login }}</h1>
    <h2>{{ $user->profiles->surname }}</h2>
    <h3>{{ $user->profiles->email }}</h3>
    <table border="1px">
        @foreach ($user2 as $us)
            <tr>
                <td>{{ $us->id }}</td>
                <td>{{ $us->login }}</td>
                <td>{{ $us->profiles->name }}</td>
                <td>{{ $us->profiles->surname }}</td>
                <td>{{ $us->profiles->email }}</td>
                <td>{{ $us->profiles->user_id }}</td>
            </tr>
        @endforeach
    </table>
    <table border="1px">
        @foreach ($profiles as $us)
            <tr>
                <td>{{ $us->name }}</td>
                <td>{{ $us->surname }}</td>
                <td>{{ $us->email }}</td>
                <td>{{ $us->user_id }}</td>
            </tr>
        @endforeach
    </table>
</body>
</html>
