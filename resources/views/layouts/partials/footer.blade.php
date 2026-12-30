<footer class="site-footer" id="contact">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-4">
                <a class="footer-brand d-flex align-items-center gap-2 mb-3" href="{{ route('home') }}">
                    <img class="brand-logo" src="{{ asset('images/logo.png') }}" alt="" width="43" height="43">
                    <span class="brand-copy"><strong>BHAROSA</strong><small>TRAVEL SAFE</small></span>
                </a>
                <p class="footer-description">Verified travel arrangements and essential safety information for a more confident journey across Nepal.</p>
            </div>
            <div class="col-6 col-lg-2">
                <h3>Platform</h3>
                <a href="{{ route('home') }}#about">About</a>
                <a href="{{ route('home') }}#features">Features</a>
                <a href="{{ route('home') }}#how-it-works">How It Works</a>
            </div>
            <div class="col-6 col-lg-3">
                <h3>Verification</h3>
                <a href="{{ route('home') }}#features">Operator Verification</a>
                <a href="{{ route('home') }}#features">Staff Qualification</a>
                <a href="{{ route('home') }}#features">Trip Readiness</a>
            </div>
            <div class="col-lg-3">
                <h3>Contact</h3>
                <p><i class="bi bi-envelope me-2"></i>hello@bharosa.nepal</p>
                <p><i class="bi bi-telephone me-2"></i>+977 980 000 0000</p>
                <p><i class="bi bi-geo-alt me-2"></i>Kathmandu, Nepal</p>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <p class="mb-0">&copy; {{ date('Y') }} BHAROSA. All rights reserved.</p>
            <div><a href="#">Privacy</a><a href="#">Terms</a><a href="#">Safety</a></div>
        </div>
    </div>
</footer>
