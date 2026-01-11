<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    private $posts = [
        'future-of-digital-marketing' => [
            'slug' => 'future-of-digital-marketing',
            'title' => 'مستقبل التسويق الرقمي في 2026',
            'excerpt' => 'توقعات واتجاهات يجب على كل رائد أعمال معرفتها للبقاء في المنافسة.',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.',
            'image' => 'https://placehold.co/800x400/FF9013/FFFFFF?text=Marketing',
            'author' => 'أحمد علي',
            'date' => '10 ديسمبر 2025',
            'category' => 'تسويق'
        ],
        'importance-of-branding' => [
            'slug' => 'importance-of-branding',
            'title' => 'لماذا الهوية البصرية مهمة لمشروعك؟',
            'excerpt' => 'كيف تؤثر الألوان والتصاميم على قرار الشراء لدى العملاء.',
            'content' => 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.',
            'image' => 'https://placehold.co/800x400/3A6F43/FFFFFF?text=Branding',
            'author' => 'سارة محمد',
            'date' => '05 ديسمبر 2025',
            'category' => 'هوية بصرية'
        ],
        'ecommerce-growth' => [
            'slug' => 'ecommerce-growth',
            'title' => 'أسرار نمو المتاجر الإلكترونية',
            'excerpt' => 'خطوات عملية لزيادة المبيعات وتحسين تجربة المستخدم.',
            'content' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo.',
            'image' => 'https://placehold.co/800x400/333333/FFFFFF?text=E-commerce',
            'author' => 'محمد حسن',
            'date' => '28 نوفمبر 2025',
            'category' => 'تجارة إلكترونية'
        ]
    ];

    public function index()
    {
        return Inertia::render('Blog/Index', [
            'posts' => array_values($this->posts)
        ]);
    }

    public function show($slug)
    {
        if (!array_key_exists($slug, $this->posts)) {
            abort(404);
        }

        return Inertia::render('Blog/Show', [
            'post' => $this->posts[$slug]
        ]);
    }
}
