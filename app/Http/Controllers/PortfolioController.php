<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Setting;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::where('is_visible', true)->orderBy('sort_order')->get();
        $services = Skill::where('is_visible', true)->orderBy('sort_order')->get();
        $settings = Setting::all()->pluck('value', 'key');

        return view('portfolio', compact('projects', 'services', 'settings'));
    }
}
