<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        return view("client.index");
    }
    public function about()
    {
        return view("client.about");
    }
    public function why_pe()
    {
        return view("client.why-pe");
    }
    public function services()
    {
        return view("client.services");
    }
    public function partners()
    {
        return view("client.partners");
    }
}
