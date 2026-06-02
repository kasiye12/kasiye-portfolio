<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Certification;
use App\Models\Gallery;
use App\Models\Blog;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::where('is_featured', true)->latest()->take(6)->get();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $skills = Skill::all()->groupBy('category');
        $experiences = Experience::latest()->get();
        $certifications = Certification::latest()->get();
        $galleries = Gallery::latest()->take(12)->get();
        $recentBlogs = Blog::where('is_published', true)->latest()->take(3)->get();

        return view('frontend.index', compact(
            'featuredProjects', 'services', 'skills', 'experiences',
            'certifications', 'galleries', 'recentBlogs'
        ));
    }
}