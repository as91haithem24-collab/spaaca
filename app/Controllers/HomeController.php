<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(Request $request): void
    {
        $locale = \App\Core\Lang::current();

        try {
            $categories = Category::visibleWithTranslation($locale);
            $featured   = Product::featured($locale, 8);
        } catch (\Throwable $e) {
            // The DB may not be configured yet (fresh install) — the homepage
            // should still render with its existing "no data yet" empty states
            // rather than showing a fatal error page.
            error_log('[HomeController::index] ' . $e->getMessage());
            $categories = [];
            $featured   = [];
        }

        $this->view('home.index', [
            'categories' => $categories,
            'featured'   => $featured,
        ]);
    }
}
