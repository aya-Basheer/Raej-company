<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    private $services = [
        'branding' => [
            'slug' => 'branding',
            'title' => 'بناء الهوية البصرية',
            'description' => 'نصمم لك هوية بصرية فريدة تعكس قيم مشروعك وترسخ في أذهان عملائك.',
            'icon' => 'branding',
            'features' => [
                'تصميم الشعار (Logo)',
                'دليل الهوية البصرية (Brand Guidelines)',
                'تصميم المطبوعات (Business Cards, etc.)',
                'هوية وسائل التواصل الاجتماعي'
            ],
            'price_start' => '2500'
        ],
        'development' => [
            'slug' => 'development',
            'title' => 'تطوير المواقع والتطبيقات',
            'description' => 'حلول برمجية متطورة تلبي احتياجات عملك.',
            'icon' => 'dev',
            'features' => [
                'تطوير الواجهات الأمامية (Frontend)',
                'تطوير الواجهات الخلفية (Backend)',
                'تطبيقات الجوال (React Native)',
                'لوحات التحكم'
            ],
            'price_start' => '5000'
        ],
        'social-media' => [
            'slug' => 'social-media',
            'title' => 'إدارة السوشيال ميديا',
            'description' => 'نزيد تفاعل جمهورك من خلال محتوى إبداعي.',
            'icon' => 'social',
            'features' => [
                'خطة محتوى شهرية',
                'تصميم المنشورات',
                'إدارة الحملات الإعلانية',
                'تقارير الأداء'
            ],
            'price_start' => '1500'
        ],
    ];

    public function index()
    {
        return \Inertia\Inertia::render('Services/Index', [
            'services' => array_values($this->services)
        ]);
    }

    public function show($slug)
    {
        if (!array_key_exists($slug, $this->services)) {
            abort(404);
        }

        return \Inertia\Inertia::render('Services/Show', [
            'service' => $this->services[$slug]
        ]);
    }
}
