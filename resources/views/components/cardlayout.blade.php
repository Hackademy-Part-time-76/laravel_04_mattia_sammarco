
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
