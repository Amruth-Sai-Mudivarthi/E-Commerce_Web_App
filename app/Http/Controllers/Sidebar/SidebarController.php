<?php

namespace App\Http\Controllers\Sidebar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SidebarController extends Controller
{
    //
    public function index(){
       return view('sidebars.index');
    }
}
