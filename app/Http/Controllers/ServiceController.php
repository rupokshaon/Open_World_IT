<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function itConsult() {
        return view('services.it-consult');
    }

    public function fullStackDev() {
        return view('services.full-stack-dev');
    }

    public function backendDev() {
        return view('services.backend-dev');
    }

    public function webDev() {
        return view('services.web-dev');
    }

    public function webDesign() {
        return view('services.web-design');
    }

    public function worepress() {
        return view('services.worepress');
    }

    public function seo() {
        return view('services.seo');
    }

    public function digitalMarket() {
        return view('services.digital-market');
    }

    public function videoEdit() {
        return view('services.video-edit');
    }

    public function logoDesign() {
        return view('services.logo-design');
    }

    public function softwareDev() {
        return view('services.software-dev');
    }

    public function aiSoftwareDev() {
        return view('services.ai-software-dev');
    }
}


