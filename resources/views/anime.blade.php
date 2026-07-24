<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categoria Anime</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <h2>Dettaglio Anime</h2>

    <div class="container d-flex mx-auto">
    <div class="row">
    
    @foreach ($response['data'] as $element)
          <div class="card" style="width: 18rem;" > 
  <img src="{{ $element['images']['jpg']['image_url'] }}" class="card-img-top" alt="...">
  <div class="card-body">
      <p class="card-text">Episodi totali: {{ $element['episodes'] }}</p>
      <p class="card-text">Durata di ogni episodio: {{ $element['duration'] }}</p>
      <p class="card-text">Stato dell'anime: {{ $element['status'] }}</p>
      <p class="card-text">Anno di uscita: {{ $element['year'] }}</p>

  </div>
</div>
    @endforeach
</div>
</div>

 
</body>

</html>