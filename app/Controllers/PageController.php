<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

/**
 * Menu / About / Offers / Gallery / Contact / Cart are Phase 2+ per
 * ARCHITECTURE.md — not built yet. Rather than letting the navbar links
 * dead-end into a raw 404, this renders an honest "coming soon" page so
 * navigation never feels broken while no functionality is faked.
 */
class PageController extends Controller
{
    public function comingSoon(Request $request, string $lang): void
    {
        $this->view('pages.coming_soon', []);
    }
}
