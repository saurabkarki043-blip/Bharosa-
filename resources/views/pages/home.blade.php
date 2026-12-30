@extends('layouts.app')
@section('title', 'Travel Safe. Explore Nepal.')

@section('content')
<section class="hero-section" id="home">
    <div class="hero-grid-pattern"></div>
    <div class="container position-relative">
        <div class="row align-items-center gy-5">
            <div class="col-lg-6">
                <span class="eyebrow"><i class="bi bi-shield-check"></i> Nepal's verified travel platform</span>
                <h1>Travel with Confidence.<br><span>Explore with Trust.</span></h1>
                <p class="hero-description">BHAROSA brings verified operators, qualified travel teams and essential trip safety information together in one platform, helping international tourists travel across Nepal with greater confidence.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('register') }}">Get Started <i class="bi bi-arrow-right"></i></a>
                    <a class="btn btn-outline-primary btn-lg" href="#features"><i class="bi bi-grid"></i> Explore Features</a>
                </div>
                <div class="hero-trust">
                    <div class="avatar-stack"><span>A</span><span>T</span><span>N</span></div>
                    <div><strong>Built for safer journeys</strong><small><i class="bi bi-star-fill"></i> Verified travel information</small></div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual" aria-label="BHAROSA trip verification dashboard illustration">
                    <div class="mountain-scene">
                        <div class="sun"></div>
                        <div class="mountain mountain-back"></div>
                        <div class="mountain mountain-front"></div>
                        <div class="trail"><span></span></div>
                    </div>
                    <div class="verification-card">
                        <div class="verification-card-head">
                            <div><small>TRIP READINESS</small><strong>Annapurna Trek</strong></div>
                            <span class="status-pill"><i class="bi bi-check-circle-fill"></i> Verified</span>
                        </div>
                        <div class="verification-progress"><span></span></div>
                        <div class="verification-items">
                            <div><i class="bi bi-building-check"></i><span><small>Operator</small><strong>Himalayan Trails</strong></span><b>Verified</b></div>
                            <div><i class="bi bi-person-check"></i><span><small>Lead Guide</small><strong>Pemba Sherpa</strong></span><b>Qualified</b></div>
                            <div><i class="bi bi-file-earmark-check"></i><span><small>Permits & Insurance</small><strong>Documentation</strong></span><b>Complete</b></div>
                        </div>
                    </div>
                    <div class="safety-float"><span><i class="bi bi-shield-fill-check"></i></span><div><strong>Safety status</strong><small>All checks complete</small></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="trust-overview" id="about">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow">One platform. Greater confidence.</span>
            <h2>Travel transparency from start to summit</h2>
            <p>BHAROSA connects the people and preparations behind every responsible journey.</p>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach([
                ['building-check','Verified Travel Operators','Confirm registered and licensed operators.'],
                ['person-badge','Qualified and Suitable Staff','Match prepared teams to each trip.'],
                ['clipboard2-check','Trip Readiness Verification','Keep permits and insurance organised.'],
                ['shield-exclamation','Tourist Safety Information','Access emergency and safety details.']
            ] as $item)
            <div class="col-sm-6 col-lg-3">
                <article class="overview-card">
                    <div class="overview-icon"><i class="bi bi-{{ $item[0] }}"></i></div>
                    <h3>{{ $item[1] }}</h3>
                    <p>{{ $item[2] }}</p>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="features-section" id="features">
    <div class="container">
        <div class="section-heading section-heading-row">
            <div><span class="eyebrow">Core platform capabilities</span><h2>Built for a safer travel ecosystem</h2></div>
            <p>Every feature strengthens trust between operators, teams and tourists.</p>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach([
                ['bi-buildings','Operator Verification','Registration and licensing document verification.','01'],
                ['bi-person-workspace','Staff Management','Manage guides, porters, drivers, qualifications and availability.','02'],
                ['bi-stars','Intelligent Staffing Engine','Recommend suitable staff by eligibility, skills, availability and workload.','03'],
                ['bi-journal-check','Trip Readiness','Organise permits, insurance and necessary trip documentation.','04'],
                ['bi-qr-code-scan','QR Team Verification','Verify assigned guides and team members before a trip begins.','05'],
                ['bi-life-preserver','Emergency Information','Provide emergency contacts, incident records and rescue information.','06'],
                ['bi-clock-history','Trip Change History','Maintain records of changes and updates to travel arrangements.','07'],
                ['bi-chat-square-heart','Trust and Feedback','Complaints, verified reviews and operator Trust Score.','08']
            ] as $feature)
            <div class="col-md-6 col-lg-3">
                <article class="feature-card">
                    <div class="feature-top"><span class="feature-icon"><i class="bi {{ $feature[0] }}"></i></span><small>{{ $feature[3] }}</small></div>
                    <h3>{{ $feature[1] }}</h3>
                    <p>{{ $feature[2] }}</p>
                    <a href="{{ route('register') }}" aria-label="Learn more about {{ $feature[1] }}">Explore <i class="bi bi-arrow-right"></i></a>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="process-section" id="how-it-works">
    <div class="container">
        <div class="section-heading text-center">
            <span class="eyebrow">How BHAROSA works</span>
            <h2>From verification to a confident journey</h2>
            <p>Tourists receive a private invitation link or QR code after confirming their trip directly with an operator.</p>
        </div>
        <div class="process-line">
            @foreach([
                ['1','bi-building-check','Operator Verification','Licensed operators and travel companies complete verification.'],
                ['2','bi-people','Trip and Team Preparation','Qualified teams and trip documents are organised and checked.'],
                ['3','bi-envelope-check','Tourist Invitation','The tourist receives private trip access after direct confirmation.'],
                ['4','bi-shield-check','Trip Verification and Safety','Details and emergency information are available for the journey.']
            ] as $step)
            <article class="process-step">
                <div class="process-number">{{ $step[0] }}</div>
                <div class="process-icon"><i class="bi {{ $step[1] }}"></i></div>
                <h3>{{ $step[2] }}</h3>
                <p>{{ $step[3] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section class="activities-section">
    <div class="container">
        <div class="section-heading section-heading-row">
            <div><span class="eyebrow">Explore Nepal safely</span><h2>Support for every kind of journey</h2></div>
            <a class="text-link" href="{{ route('register') }}">Join the network <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach([
                ['trekking','Trekking','Mountain trails and high-altitude journeys','bi-signpost-split'],
                ['culture','Cultural Tours','Heritage, communities and living traditions','bi-bank'],
                ['city','City Tours','Landmarks and local urban experiences','bi-buildings'],
                ['rafting','Rafting','Rivers, rapids and guided adventure','bi-water']
            ] as $activity)
            <div class="col-sm-6 col-lg-3">
                <article class="activity-card activity-{{ $activity[0] }}">
                    <div class="activity-overlay"></div>
                    <div class="activity-icon"><i class="bi {{ $activity[3] }}"></i></div>
                    <div class="activity-content"><h3>{{ $activity[1] }}</h3><p>{{ $activity[2] }}</p><span>Explore <i class="bi bi-arrow-right"></i></span></div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-panel">
            <div class="cta-pattern"></div>
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="eyebrow eyebrow-light">Start travelling informed</span>
                    <h2>Your Journey Deserves More Confidence.</h2>
                    <p>Stay informed, access verified trip details and travel with greater peace of mind through BHAROSA.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="btn btn-light btn-lg" href="{{ route('register') }}">Get Started <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
