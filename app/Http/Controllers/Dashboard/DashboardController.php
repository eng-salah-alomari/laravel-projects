<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $projectsCount = Project::count();
        $skillsCount = Skill::count();
        $experiencesCount = Experience::count();
        $educationsCount = Education::count();
        $certificatesCount = Certificate::count();
        $messagesCount = ContactMessage::count();
        $unreadMessagesCount = ContactMessage::where('status', 'new')->count();

        return view('dashboard.index', [
            'projectsCount' => $projectsCount,
            'skillsCount' => $skillsCount,
            'experiencesCount' => $experiencesCount,
            'educationsCount' => $educationsCount,
            'certificatesCount' => $certificatesCount,
            'careerTotal' => $experiencesCount + $educationsCount + $certificatesCount,
            'messagesCount' => $messagesCount,
            'unreadMessagesCount' => $unreadMessagesCount,
            'recentProjects' => Project::with('category')->latest()->take(5)->get(),
        ]);
    }
}