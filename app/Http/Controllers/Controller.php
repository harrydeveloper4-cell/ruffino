<?php

namespace App\Http\Controllers;
use App\Models\Config;

abstract class Controller
{
    public function __construct()
    {
        $site_setting = (object) Config::pluck('value', 'key')->toArray();
        view()->share('site_setting', $site_setting);
    }
}
