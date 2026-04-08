<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BLOG</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-dark">
    <nav class="navbar navbar-expand-lg bg-body-tertiary gap-3 ">
        <div class="container-fluid">
            <a class="nav-link ms-4 fs-5  @if (request()->routeIs('welcome')) active fw-bold @endif" href="/">home</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-2 me-auto mb-2 mb-lg-0">
                    <li><a class="nav-link  @if (request()->routeIs('chi-siamo')) active fw-bold @endif" href="/chi-siamo">chi siamo</a>
                    </li>
                    <li><a class="nav-link  @if (request()->routeIs('viaggi')) active fw-bold @endif" href="/viaggi">viaggi </a>
                    </li>
                    <li><a class="nav-link  @if (request()->routeIs('servizi')) active fw-bold @endif" href="/servizi">servizi</a>
                    </li>
                    <li><a class="nav-link  @if (request()->routeIs('contatti')) active fw-bold @endif" href="/contatti">contattaci</a>
                    </li>
                </ul>
                <form class="d-flex" role="search me-4">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
        </div>
    </nav>
    {{ $slot }}
</body>

</html>
