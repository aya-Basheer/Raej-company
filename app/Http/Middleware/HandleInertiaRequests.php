<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = app()->getLocale();
        $path = base_path('lang/' . $locale . '.json');
        
        \Illuminate\Support\Facades\Log::info("HandleInertiaRequests Debug: Locale={$locale}, Path={$path}, Exists=" . (file_exists($path) ? 'Yes' : 'No'));

        $translations = [];
        if (file_exists($path)) {
            $json = file_get_contents($path);
            $translations = json_decode($json, true) ?: [];
            if (json_last_error() !== JSON_ERROR_NONE) {
                 \Illuminate\Support\Facades\Log::error("JSON Decode Error: " . json_last_error_msg());
            }
        }

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'notifications' => $request->user() ? $request->user()->unreadNotifications : [],
            ],
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'locale' => $locale,
            'translations' => $translations,
        ];
    }
}
