<nav class="navbar navbar-expand-lg bharosa-navbar sticky-top" aria-label="Primary navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}" aria-label="BHAROSA home">
            <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="" width="43" height="43">
            <span class="brand-copy">
                <strong>BHAROSA</strong>
                <small>TRAVEL SAFE</small>
            </span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavigation">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#home">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#features">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#how-it-works">How It Works</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">Contact</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 nav-actions">
                <a class="btn btn-outline-primary btn-nav" href="{{ route('login') }}">Login</a>
                <a class="btn btn-primary btn-nav" href="{{ route('register') }}">Get Started</a>
            </div>
        </div>
    </div>
</nav>
