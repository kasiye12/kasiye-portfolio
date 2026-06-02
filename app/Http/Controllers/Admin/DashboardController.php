<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certification;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\Message;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get all statistics for the dashboard
        $data = [
            'totalProjects' => Project::count(),
            'totalServices' => Service::count(),
            'totalSkills' => Skill::count(),
            'totalExperiences' => Experience::count(),
            'totalCertifications' => Certification::count(),
            'totalGalleries' => Gallery::count(),
            'totalBlogs' => Blog::count(),
            'unreadMessages' => Message::where('is_read', false)->count(),
            'totalMessages' => Message::count(),
            'recentProjects' => Project::latest()->take(5)->get(),
            'recentMessages' => Message::latest()->take(5)->get(),
            'recentBlogs' => Blog::latest()->take(5)->get(),
        ];
        
        return view('admin.dashboard', $data);
    }
}