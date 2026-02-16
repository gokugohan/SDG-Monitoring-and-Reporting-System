<?php

namespace App\Http\Controllers;

class ApiDocumentationController extends Controller
{
    public function __invoke()
    {
        return view('api.documentation');
    }
}
