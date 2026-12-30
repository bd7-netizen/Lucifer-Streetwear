@extends('layouts.app')

@section('title', 'لوك بوك | LUCIFER')

@section('content')
    <section class="inner-hero lookbook-hero">
        <div class="container d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-4">
            <div>
                <p class="eyebrow"><span></span> لوك بوك 01</p>
                <h1>ليل طويل.<br><em>ستايل أطول.</em></h1>
            </div>
            <p class="inner-lead mb-md-2">مجموعة من الإطلالات التي تتحرك بين الهدوء والجرأة، بنفس روح LUCIFER.</p>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="lookbook-grid">
                <article class="look-card look-one"><span>01</span><strong>FORM / FUNCTION</strong></article>
                <article class="look-card look-two"><span>02</span><strong>NOISE / SILENCE</strong></article>
                <article class="look-card look-three"><span>03</span><strong>MOVE / STAY</strong></article>
            </div>
            <div class="text-center mt-5"><a class="btn btn-dark-lucifer" href="{{ route('products.index') }}">تسوّق الإطلالات <span>↗</span></a></div>
        </div>
    </section>
@endsection
