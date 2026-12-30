@extends('layouts.app')

@section('title', $product['name'] . ' | LUCIFER')

@section('content')
    <section class="section-space detail-section">
        <div class="container">
            <a class="back-link" href="{{ route('products.index') }}">→ العودة إلى المجموعة</a>
            <div class="row g-5 align-items-center mt-2">
                <div class="col-lg-6">
                    <div class="detail-visual product-{{ $product['id'] }}"><span class="detail-stamp">L / 99</span><img src="{{ asset('images/' . $product['image']) }}" alt="{{ $product['name'] }}"></div>
                </div>
                <div class="col-lg-5 offset-lg-1">
                    <p class="eyebrow"><span></span> {{ $product['category'] }}</p>
                    <h1 class="detail-title">{{ $product['name'] }}<em>.</em></h1>
                    <div class="detail-price">{{ number_format($product['price'], 0) }} <small>₪</small></div>
                    <p class="detail-description">{{ $product['description'] }}</p>
                    <div class="detail-data">
                        <div><span>التصنيف</span><strong>{{ $product['category'] }}</strong></div>
                        <div><span>اللون</span><strong>{{ $product['color'] }}</strong></div>
                        <div><span>الحالة</span><strong>{{ $product['stock'] }}</strong></div>
                        <div><span>الرقم</span><strong>#{{ str_pad($product['id'], 2, '0', STR_PAD_LEFT) }}</strong></div>
                    </div>
                    <a class="btn btn-lucifer w-100 mt-4" href="{{ route('contact') }}">اسأل عن القطعة <span>↗</span></a>
                </div>
            </div>
        </div>
    </section>
@endsection
