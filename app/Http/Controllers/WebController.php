<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\WebSetting;

class WebController extends Controller
{
    public function index()
    {
        $setting = WebSetting::first() ?? new WebSetting();
        $galleries = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();

        return view('web.home', compact('setting', 'galleries'));
    }
}
