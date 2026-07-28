<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebController extends Controller
{
    protected $base_path_content = 'contents';

    public function dash(): View
    {
        return view("{$this->base_path_content}.dash");
    }

    public function docs(): View
    {
        return view("{$this->base_path_content}.docs");
    }
}
