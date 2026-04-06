<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function layoutStatic()
    {
        return view('pages/layout-static', ['title' => 'Static Navigation']);
    }

    public function layoutSidenavLight()
    {
        return view('pages/layout-sidenav-light', ['title' => 'Sidenav Light']);
    }
}
