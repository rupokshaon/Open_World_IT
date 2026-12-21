<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function index()
    {
        $lines = [
            "User-agent: *",
            "Disallow: /admin",
            "Disallow: /login",
            "Disallow: /register",
            "Allow: /",
            "",
            "Sitemap: https://futuredigitalit.com/sitemap.xml"
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain');
    }
}
