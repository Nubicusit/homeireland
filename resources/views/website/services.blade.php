@extends('layouts.website.main')
@section('content')

<style>
    .page-section {
        padding: 40px 0;
    }

    .section-one {
        margin-top: 60px;
    }

    .section-divider {
        border: none;
        border-top: 1px solid #ccc;
        margin: 40px 0;
    }

    .section-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .section-title {
        font-size: clamp(24px, 2vw, 36px);
        color: black;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    .section-text {
        font-size: clamp(15px, 1vw, 17px);
        line-height: 1.8;
        color: #333;
        text-align: justify;
    }

    .policy-content p {
        margin-bottom: 1.1rem;
        line-height: 1.8;
    }

    .policy-content strong, .policy-content b {
        font-weight: 700;
        color: #111;
    }

    .policy-content ul, .policy-content ol {
        margin-bottom: 1.2rem;
        padding-left: 2rem;
    }

    .policy-content li {
        margin-bottom: 0.4rem;
    }

    .policy-content h1, .policy-content h2, .policy-content h3, .policy-content h4 {
        margin-top: 1.5rem;
        margin-bottom: 0.8rem;
        font-weight: 600;
        color: #111;
    }

    .policy-content blockquote {
        border-left: 4px solid #dc3545;
        padding-left: 1rem;
        margin: 1.2rem 0;
        color: #555;
        font-style: italic;
    }

</style>
<section class="page-section section-one" id="one">
    <h1 class="section-title">Privacy</h1>
    <div class="section-container">
        <div class="section-text policy-content">{!! $term->privacy ?? 'No privacy policy available.' !!}</div>
    </div>
</section>

<hr class="section-divider">
<section class="page-section" id="two">
    <h1 class="section-title">Equality</h1>
    <div class="section-container">
        <div class="section-text policy-content">{!! $term->equality ?? 'No equality available.' !!}</div>
    </div>
</section>

<hr class="section-divider">
<section class="page-section" id="three">
    <h1 class="section-title">Cookie Policy</h1>
    <div class="section-container">
        <div class="section-text policy-content">{!! $term->cookie ?? 'No cookie available.' !!}</div>
    </div>
</section>

<hr class="section-divider">
<section class="page-section" id="four">
    <h1 class="section-title">Terms of Use</h1>
    <div class="section-container">
        <div class="section-text policy-content">{!! $term->terms ?? 'No terms available.' !!}</div>
    </div>
</section>

<script>
window.onload = function() {
    if (window.location.hash) {
        const element = document.getElementById(window.location.hash.substring(1));
        if (element) {
            element.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }
};
</script>

@endsection
