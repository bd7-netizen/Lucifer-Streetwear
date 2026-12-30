<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('products.index', [
            'products' => $this->products(),
            'heading' => 'كل القطع',
            'activeCategory' => null,
        ]);
    }

    public function show(string $product): View
    {
        $selectedProduct = collect($this->products())->firstWhere('id', $product);

        if ($selectedProduct === null) {
            abort(404);
        }

        return view('products.show', ['product' => $selectedProduct]);
    }

    public function category(string $category): View
    {
        $products = collect($this->products())
            ->where('category_slug', $category)
            ->values()
            ->all();

        $categoryNames = [
            'hoodies' => 'هوديز',
            'tees' => 'تيشيرتات',
            'outerwear' => 'جاكيتات',
            'bottoms' => 'بناطيل',
        ];

        return view('products.index', [
            'products' => $products,
            'heading' => $categoryNames[$category] ?? 'التصنيف',
            'activeCategory' => $category,
        ]);
    }

    private function products(): array
    {
        return [
            [
                'id' => 1,
                'name' => 'هودي الظل',
                'category' => 'هوديز',
                'category_slug' => 'hoodies',
                'price' => 49,
                'description' => 'هودي قطني ثقيل بقصة واسعة وشعار مطرّز يمنحك طبقة يومية مريحة وجريئة.',
                'color' => 'أسود فحمي',
                'stock' => 'متوفر',
                'image' => 'product-hoodie.svg',
            ],
            [
                'id' => 2,
                'name' => 'تيشيرت الختم',
                'category' => 'تيشيرتات',
                'category_slug' => 'tees',
                'price' => 29,
                'description' => 'تيشيرت يومي من قطن ناعم بقصة مستقيمة وطباعة أمامية مستوحاة من هوية LUCIFER.',
                'color' => 'أوف وايت',
                'stock' => 'متوفر',
                'image' => 'product-tee.svg',
            ],
            [
                'id' => 3,
                'name' => 'جاكيت الليل',
                'category' => 'جاكيتات',
                'category_slug' => 'outerwear',
                'price' => 89,
                'description' => 'جاكيت خفيف مقاوم للهواء، بتفاصيل معدنية وقصة عملية للّوك الحضري.',
                'color' => 'رمادي معدني',
                'stock' => 'متوفر',
                'image' => 'product-jacket.svg',
            ],
            [
                'id' => 4,
                'name' => 'بنطال الفوضى',
                'category' => 'بناطيل',
                'category_slug' => 'bottoms',
                'price' => 64,
                'description' => 'بنطال كارغو واسع بجيوب متعددة وخامة متينة مصمم للحركة طوال اليوم.',
                'color' => 'زيتوني داكن',
                'stock' => 'كمية محدودة',
                'image' => 'product-cargo.svg',
            ],
            [
                'id' => 5,
                'name' => 'هودي الشفق',
                'category' => 'هوديز',
                'category_slug' => 'hoodies',
                'price' => 55,
                'description' => 'طبقة ناعمة بدرجة بنفسجية عميقة، مع قبعة مزدوجة وتفصيل مطاطي عند الأكمام.',
                'color' => 'بنفسجي داكن',
                'stock' => 'متوفر',
                'image' => 'product-purple.svg',
            ],
            [
                'id' => 6,
                'name' => 'كاب 99',
                'category' => 'إكسسوارات',
                'category_slug' => 'accessories',
                'price' => 24,
                'description' => 'كاب بتصميم منخفض وشعار 99 مطرّز ليكمل الإطلالة بدون مبالغة.',
                'color' => 'أسود',
                'stock' => 'آخر قطع',
                'image' => 'product-cap.svg',
            ],
        ];
    }
}
