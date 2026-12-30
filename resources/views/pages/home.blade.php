@extends('layouts.app')

@section('title', 'LUCIFER | ارتدِ حضورك')

@section('content')
    <section class="hero-section">
        <div class="container position-relative">
            <div class="hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow"><span></span> مجموعة الشتاء 2026</p>
                    <h1>ارتدِ<br><em>حضورك.</em></h1>
                    <p class="hero-lead">قطع حضرية مصممة لتكون مختلفة، مريحة، وصريحة مثلك تمامًا.</p>
                    <div class="hero-actions">
                        <a class="btn btn-lucifer" href="{{ route('products.index') }}">اكتشف المجموعة <span>↗</span></a>
                        <a class="text-link" href="{{ route('about') }}">قصتنا <span>←</span></a>
                    </div>
                    <div class="hero-stats">
                        <div><strong>06</strong><span>قطع مختارة</span></div>
                        <div><strong>99%</strong><span>هوية أصلية</span></div>
                        <div><strong>24/7</strong><span>ستايل حاضر</span></div>
                    </div>
                </div>
                <div class="hero-art" aria-label="تصميم تجريدي لمجموعة LUCIFER">
                    <div class="hero-orbit orbit-one"></div>
                    <div class="hero-orbit orbit-two"></div>
                    <div class="hero-sphere"></div>
                    <div class="hero-label label-top">NO RULES<br><span>JUST FORM</span></div>
                    <div class="hero-label label-bottom">L / 99</div>
                    <div class="hero-number">01</div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space section-dark">
        <div class="container">
            <div class="section-heading d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-3">
                <div>
                    <p class="eyebrow"><span></span> اختياراتنا</p>
                    <h2>الأساسيات، <em>بطريقتنا.</em></h2>
                </div>
                <a class="text-link light-link" href="{{ route('products.index') }}">عرض كل القطع <span>←</span></a>
            </div>
            <div class="category-grid mt-5">
                <a class="category-card category-card-dark" href="{{ route('products.category', 'hoodies') }}">
                    <span class="category-index">01</span><span class="category-name">هوديز</span><span class="category-arrow">↗</span>
                </a>
                <a class="category-card category-card-accent" href="{{ route('products.category', 'tees') }}">
                    <span class="category-index">02</span><span class="category-name">تيشيرتات</span><span class="category-arrow">↗</span>
                </a>
                <a class="category-card category-card-light" href="{{ route('products.category', 'outerwear') }}">
                    <span class="category-index">03</span><span class="category-name">جاكيتات</span><span class="category-arrow">↗</span>
                </a>
                <a class="category-card category-card-outline" href="{{ route('products.category', 'bottoms') }}">
                    <span class="category-index">04</span><span class="category-name">بناطيل</span><span class="category-arrow">↗</span>
                </a>
            </div>
        </div>
    </section>

    <section class="section-space feature-section">
        <div class="container">
            <div class="feature-panel">
                <div class="feature-copy">
                    <p class="eyebrow"><span></span> لماذا LUCIFER؟</p>
                    <h2>ما نلبسه<br><em>يحكي عنّا.</em></h2>
                    <p>لا نطارد الترند. نصنع القطع التي تبقى معك بعد أن يهدأ كل شيء: خامات واضحة، قصّات مريحة، وتفاصيل لها معنى.</p>
                    <a class="btn btn-dark-lucifer" href="{{ route('about') }}">اعرف أكثر <span>↗</span></a>
                </div>
                <div class="feature-mark"><span>L</span><small>lucifer<br>streetwear</small></div>
            </div>
        </div>
    </section>
@endsection
