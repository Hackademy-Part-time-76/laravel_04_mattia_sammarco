<x-layout>
    <h1 class="text-center bg-primary">AGENZIA VIAGGI</h1>
    <hr>
    <h3 class="text-center text-white">TUTTI I VIAGGI</h3>
    <div id="carouselExample" class="carousel slide text-center carousel-custom">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://picsum.photos/id/237/600/600" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/37/600/600" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/637/600/600" class="d-block w-100" alt="...">
            </div>
        </div>
        <style>
            .carousel-custom {
                width: 70%;
                margin: 0 auto;
            }

            .carousel-custom img {
                height: 500px;
                object-fit: cover;
            }
        </style>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <div class="bg-white">
        <p class="m-3 ">Lorem ipsum dolor sit amet consectetur adipisicing elit. Alias quia deserunt eius sunt
            magni
            nisi dolor cum
            itaque libero consequuntur incidunt culpa sapiente non at hic voluptates distinctio voluptate dolore iusto
            id,
            doloremque quos? Quisquam, asperiores rerum esse, fugiat excepturi laboriosam ea quasi cupiditate in
            aperiam
            veritatis ratione eos nobis?</p>
    </div>
    >
    <div class="d-flex gap-3 justify-content-center">
               @foreach ($viaggi as $viaggio)
               <x-cardlayout
                    titolo="{{ $viaggio['titolo'] }}" 
                    descrizione="{{ $viaggio['descrizione'] }}"
                    durata="{{ $viaggio['durata'] }}"
                    prezzo="{{ $viaggio['prezzo'] }}" slug="{{ $viaggio['slug'] }}"
              />
            @endforeach
    </div>
</x-layout>
<p class="text-white">Lorem ipsum dolor sit amet consectetur adipisicing elit. Porro, aliquam odit sint quidem rerum,
    deserunt consequatur
    nesciunt libero quaerat fugit officiis laborum dicta impedit ducimus quo tempore consequuntur ea illum! Eligendi
    mollitia laudantium similique iste?</p>
