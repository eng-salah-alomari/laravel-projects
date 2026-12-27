<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('web.index', [
            'profile' => Profile::first(),
            'setting' => Setting::first(),
            'categories' => Category::orderBy('sort_order')->orderBy('name')->get(),
            'projects' => Project::with('category')->orderByDesc('is_featured')->orderBy('sort_order')->latest()->get(),
            'skills' => Skill::orderBy('sort_order')->orderByDesc('proficiency')->get(),
            'experiences' => Experience::orderByDesc('is_current')->orderByDesc('start_date')->get(),
            'educations' => Education::orderByDesc('start_date')->get(),
            'certificates' => Certificate::orderByDesc('issue_date')->get(),
            'socialLinks' => SocialLink::orderBy('sort_order')->get(),
        ]);
    }
}