<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    private function getProjects()
    {
        return [
            1 => [
                'id' => 1,
                'title' => __('Project 1 Title'),
                'category' => 'web',
                'category_name' => __('Web Apps'),
                'image' => '/images/portfolio/project_1.png',
                'description' => __('Project 1 Desc'),
                'client' => 'Al-Jawhara Jewelry',
                'date' => '2023-10-15',
                'gallery' => [
                    '/images/portfolio/project_1.png',
                ]
            ],
            2 => [
                'id' => 2,
                'title' => __('Project 2 Title'),
                'category' => 'branding',
                'category_name' => __('Branding'),
                'image' => '/images/portfolio/project_2.png',
                'description' => __('Project 2 Desc'),
                'client' => 'Namaa Company',
                'date' => '2023-11-20',
                'gallery' => [
                    '/images/portfolio/project_2.png',
                ]
            ],
            3 => [
                'id' => 3,
                'title' => __('Project 3 Title'),
                'category' => 'marketing',
                'category_name' => __('Marketing'),
                'image' => '/images/portfolio/project_3.png',
                'description' => __('Project 3 Desc'),
                'client' => 'Fashion Store',
                'date' => '2024-04-01',
                'gallery' => [
                    '/images/portfolio/project_3.png',
                ]
            ],
        ];
    }

    public function index()
    {
        return \Inertia\Inertia::render('Portfolio/Index', [
            'projects' => array_values($this->getProjects())
        ]);
    }

    public function show($id)
    {
        $projects = $this->getProjects();
        if (!array_key_exists($id, $projects)) {
            abort(404);
        }

        return \Inertia\Inertia::render('Portfolio/Show', [
            'project' => $projects[$id]
        ]);
    }
}
