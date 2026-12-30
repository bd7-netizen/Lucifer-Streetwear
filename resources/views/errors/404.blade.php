@extends('layouts.app')

@section('title', '404 | LUCIFER')

@section('content')
    <section class="error-section">
        <div class="container text-center">
            <p class="error-code">404</p>
            <p class="eyebrow justify-content-center"><span></span> الصفحة غير موجودة <span></span></p>
            <h1>واضح إنك<br><em>ضعت شوي.</em></h1>
            <p class="error-copy">الرابط الذي فتحته غير موجود أو تغيّر مكانه. ارجع للبداية وخلي الستايل يكمل.</p>
            <a class="btn btn-lucifer" href="{{ route('home') }}">العودة للرئيسية <span>↗</span></a>
        </div>
    </section>
@endsection
