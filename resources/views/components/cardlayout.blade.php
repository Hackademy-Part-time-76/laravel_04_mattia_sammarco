  <!doctype html>
  <html lang="en">

  <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>VIaggi</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body>
      <main class="mt-5">
          <div class="container">
              <div class="d-flex flex-wrap justify-content-center gap-4">
                  <div class="card shadow-sm" style="width: 18rem;">
                      <img src="https://picsum.photos/id/737/200/200" class="card-img-top" alt="...">
                      <div class="card-body text-center">
                          <h5 class="card-title text-primary fw-bold">{{ $titolo }}</h5>
                          <p class="card-text text-secondary">{{ $descrizione }}</p>
                          <p class="card-text"><span class="badge bg-primary">{{ $durata }}</span></p>
                          <p class="card-text fw-bold">€ {{ $prezzo }}</p>
                          <a href="/viaggi/{{ $slug }}" class="btn btn-primary mt-2">Scopri di più</a>
                      </div>
                  </div>
              </div>
          </div>
      </main>


      {{ $slot }}
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
      </script>
  </body>

  </html>
