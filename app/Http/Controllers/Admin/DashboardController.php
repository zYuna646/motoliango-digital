<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        return view('admin.dashboard');
    }

    /**
     * Return admin menu JSON
     */
    public function getMenu()
    {
        $path = public_path('json/admin-menu.json');
        
        if (File::exists($path)) {
            $menu = json_decode(File::get($path), true);
            return response()->json($menu);
        }
        
        return response()->json([]);
    }
}