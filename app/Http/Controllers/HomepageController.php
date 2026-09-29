<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slide; 

class HomepageController extends Controller
{
    public function index() {
        $itemslide = Slide::all(); 
        $data = array(
            'title' => 'Homepage',
            'itemslide' => $itemslide
        );
        return view('homepage.index', $data);
    }

    public function about() {
        $data = array('title' => 'About Us');
        return view('homepage.about', $data);
    }

    public function contact() {
        $data = array('title' => 'Contact Us');
        return view('homepage.contact', $data);
    }

    public function menu() {
        $data = array('title' => 'Menu');
        return view('homepage.menu', $data);
    }

    public function kategori() {
        $data = array('title' => 'Kategori');
        return view('homepage.kategori', $data);
    }
}
