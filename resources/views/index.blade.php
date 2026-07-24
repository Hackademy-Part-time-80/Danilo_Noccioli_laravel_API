<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lista Anime</title>
</head>

<body>

    <h2>Lista categorie Anime</h2>
    <div class="d-flex">
    <ul>
        @foreach ($response['data'] as $element)
            <li> <a href="{{ route('category', $element['mal_id']) }}">{{ $element['name'] }}</a> </li>
        @endforeach
    </ul>
</div>

</body>

</html>
