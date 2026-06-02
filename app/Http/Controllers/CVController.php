<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certification;
use App\Models\Gallery;
use App\Models\Blog;
use App\Models\User;

class CVController extends Controller
{
    public function generate()
    {
        // Get all data from database
        $user = User::where('is_admin', true)->first();
        $projects = Project::latest()->get();
        $services = Service::where('is_active', true)->get();
        $skills = Skill::all();
        $experiences = Experience::latest()->get();
        $certifications = Certification::latest()->get();
        $gallery = Gallery::latest()->take(8)->get();
        $blogs = Blog::where('is_published', true)->latest()->take(5)->get();
        
        // Calculate statistics
        $stats = [
            'total_projects' => Project::count(),
            'total_services' => Service::count(),
            'total_skills' => Skill::count(),
            'total_experience' => Experience::count(),
            'total_certifications' => Certification::count(),
            'years_experience' => 5,
        ];
        
        $data = [
            'user' => $user,
            'projects' => $projects,
            'services' => $services,
            'skills' => $skills,
            'experiences' => $experiences,
            'certifications' => $certifications,
            'gallery' => $gallery,
            'blogs' => $blogs,
            'stats' => $stats,
            'generated_date' => now()->format('F d, Y'),
        ];
        
        $pdf = Pdf::loadView('cv.complete', $data);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
        ]);
        
        return $pdf->download('Kasiye_Taye_Complete_Portfolio_CV_' . date('Y-m-d') . '.pdf');
    }
    
    public function preview()
    {
        $user = User::where('is_admin', true)->first();
        $projects = Project::latest()->get();
        $services = Service::where('is_active', true)->get();
        $skills = Skill::all();
        $experiences = Experience::latest()->get();
        $certifications = Certification::latest()->get();
        $gallery = Gallery::latest()->take(8)->get();
        $blogs = Blog::where('is_published', true)->latest()->take(5)->get();
        
        $stats = [
            'total_projects' => Project::count(),
            'total_services' => Service::count(),
            'total_skills' => Skill::count(),
            'total_experience' => Experience::count(),
            'total_certifications' => Certification::count(),
            'years_experience' => 5,
        ];
        
        return view('cv.complete', compact('user', 'projects', 'services', 'skills', 'experiences', 'certifications', 'gallery', 'blogs', 'stats'));
    }
}