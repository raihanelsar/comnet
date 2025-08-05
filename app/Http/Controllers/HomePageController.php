<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index() {
        $data = array('title' => 'Homepage');
        return view('homepage.index', $data);
    }
    public function about() {
        $data = array('title' => 'Tentang Kami');
        return view('homepage.about', $data);
    }
}
