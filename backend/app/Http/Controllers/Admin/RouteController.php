<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Route;
use Illuminate\View\View;

class RouteController extends Controller
{
    public function index(): View
    {
        $routes = Route::with('stops')->orderBy('origin_city')->get();

        return view('admin.routes.index', compact('routes'));
    }
}
