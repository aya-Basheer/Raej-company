<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PricingController extends Controller
{
    private $packages = [
        [
            'title' => 'الباقة الأساسية',
            'price' => '2500',
            'description' => 'مثالية للشركات الناشئة والمشاريع الصغيرة.',
            'features' => [
                'تصميم شعار (3 نماذج)',
                'هوية بصرية مبسطة',
                'تصميم بطاقة عمل',
                'تسليم الملفات المصدرية'
            ],
            'is_popular' => false,
            'cta' => 'ابدأ الآن'
        ],
        [
            'title' => 'الباقة الاحترافية',
            'price' => '5000',
            'description' => 'الحل الأمثل للشركات التي تبحث عن تميز كامل.',
            'features' => [
                'كل مميزات الباقة الأساسية',
                'دليل إرشادي للهوية',
                'تصميم بروفايل الشركة',
                'تصاميم للسوشيال ميديا (5 قوالب)',
                'دعم فني لمدة شهر'
            ],
            'is_popular' => true,
            'cta' => 'الأكثر طلباً'
        ],
        [
            'title' => 'باقة الشركات',
            'price' => '9000',
            'description' => 'حلول متكاملة للمؤسسات الكبرى.',
            'features' => [
                'كل مميزات الباقة الاحترافية',
                'تطوير موقع تعريفي',
                'خطة محتوى شهرية',
                'إدارة حملة إعلانية واحدة',
                'دعم فني وحماية لمدة 3 أشهر'
            ],
            'is_popular' => false,
            'cta' => 'تواصل معنا'
        ]
    ];

    public function index()
    {
        return Inertia::render('Pricing', [
            'packages' => $this->packages
        ]);
    }
}
