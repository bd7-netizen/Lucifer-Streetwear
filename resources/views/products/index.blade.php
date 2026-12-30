@extends('layouts.app')

@section('title', $heading . ' | LUCIFER')

@section('content')
    <section class="catalog-hero">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-4">
            <div>
                <p class="eyebrow"><span></span> LUCIFER / COLLECTION 01</p>
                <h1>{{ $heading }}<em>.</em></h1>
            </div>
            <p class="catalog-intro mb-md-2">قطع مختارة بعناية لتكمل يومك، وتترك أثرها بعده.</p>
        </div>
    </section>

    <section class="section-space catalog-section">
        <div class="container">
            <div class="filter-row mb-4">
                <a @class(['filter-chip', 'selected' => $activeCategory === null]) href="{{ route('products.index') }}">الكل</a>
                <a @class(['filter-chip', 'selected' => $activeCategory === 'hoodies']) href="{{ route('products.category', 'hoodies') }}">هوديز</a>
                <a @class(['filter-chip', 'selected' => $activeCategory === 'tees']) href="{{ route('products.category', 'tees') }}">تيشيرتات</a>
                <a @class(['filter-chip', 'selected' => $activeCategory === 'outerwear']) href="{{ route('products.category', 'outerwear') }}">جاكيتات</a>
                <a @class(['filter-chip', 'selected' => $activeCategory === 'bottoms']) href="{{ route('products.category', 'bottoms') }}">بناطيل</a>
            </div>
            <div class="row g-4">
                @forelse ($products as $product)
                    <div class="col-md-6 col-xl-4">
                        <article @class(['product-card', 'product-first' => $loop->first, 'product-last' => $loop->last])>
                            <div class="product-visual product-{{ $product['id'] }}">
                                <span class="product-number">0{{ $loop->iteration }}</span>
                                @if ($product['price'] < 50)
                                    <span class="sale-badge">عرض خاص</span>
                                @endif
                                <img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}">
                            </div>
                            <div class="product-info">
                                <div class="d-flex justify-content-between gap-3">
                                    <div><p class="product-category">{{ $product['category'] }}</p><h2>{{ $product['name'] }}</h2></div>
                                    <strong class="product-price">{{ number_format($product['price'], 0) }} <small>₪</small></strong>
                                </div>
                                @if ($loop->first)
                                    <p class="loop-note">أول قطعة في المجموعة</p>
                                @elseif ($loop->last)
                                    <p class="loop-note">آخر قطعة في العرض الحالي</p>
                                @endif
                                <a class="product-link" href="{{ route('products.show', $product['id']) }}">التفاصيل <span>↗</span></a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="empty-state"><div class="empty-icon">∅</div><h2>لا يوجد عناصر حاليًا</h2><p>جرّب تصنيفًا آخر، أو ارجع لكل القطع.</p><a class="btn btn-dark-lucifer" href="{{ route('products.index') }}">عرض كل القطع <span>↗</span></a></div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
