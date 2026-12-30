@extends('layouts.app')

@section('title', 'تواصل معنا | LUCIFER')

@section('content')
    <section class="inner-hero contact-hero">
        <div class="container">
            <p class="eyebrow"><span></span> تواصل معنا</p>
            <h1>خلّينا<br><em>نسمعك.</em></h1>
            <p class="inner-lead">عندك سؤال عن المقاس، الطلب أو أي شيء آخر؟ اكتب لنا، ونرجع لك بأقرب وقت.</p>
        </div>
    </section>

    <section class="section-space contact-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="contact-card contact-card-dark">
                        <p class="eyebrow"><span></span> تواصل مباشر</p>
                        <h2>نحن هنا<br><em>لأجلك.</em></h2>
                        <div class="contact-detail"><span>البريد</span><strong>hello@lucifer99.example</strong></div>
                        <div class="contact-detail"><span>الدوام</span><strong>السبت - الخميس، 9:00 - 17:00</strong></div>
                        <div class="contact-detail"><span>الموقع</span><strong>رام الله، فلسطين</strong></div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="contact-form-card">
                        <h3>أرسل رسالة</h3>
                        <form action="{{ route('contact') }}" method="get">
                            <div class="row g-3">
                                <div class="col-md-6"><label for="name">الاسم</label><input id="name" class="form-control" type="text" placeholder="اكتب اسمك"></div>
                                <div class="col-md-6"><label for="email">البريد الإلكتروني</label><input id="email" class="form-control" type="email" placeholder="name@example.com"></div>
                                <div class="col-12"><label for="message">رسالتك</label><textarea id="message" class="form-control" rows="5" placeholder="كيف نقدر نساعدك؟"></textarea></div>
                                <div class="col-12"><button class="btn btn-lucifer" type="submit">إرسال الرسالة <span>↗</span></button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
