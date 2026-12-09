<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Education;
use App\Models\Skill;
use App\Models\Project;
use App\Models\ContactMessage;

class PortfolioController extends Controller
{
    private function getProfile()
    {
        return Profile::firstOrFail();
    }

    public function home()
    {
        $profile = $this->getProfile();

        $skills = Skill::orderBy('name')->get();

        $projects = Project::where(
            'is_featured',
            true
        )->latest()->take(3)->get();

        return view('portfolio.home', compact(
            'profile',
            'skills',
            'projects'
        ));
    }

    public function about()
    {
        $profile = $this->getProfile();

        $skills = Skill::orderBy('name')->get();

        $educations = Education::orderByDesc(
            'start_year'
        )->get();

        return view('portfolio.about', compact(
            'profile',
            'skills',
            'educations'
        ));
    }

    public function projects()
    {
        $profile = $this->getProfile();

        $projects = Project::latest()->get();

        return view('portfolio.projects', compact(
            'profile',
            'projects'
        ));
    }

    public function contact()
    {
        $profile = $this->getProfile();

        return view('portfolio.contact', compact(
            'profile'
        ));
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|max:3000'
        ]);

        ContactMessage::create($validated);

        return redirect()
            ->route('contact')
            ->with('success', 'Pesan berhasil dikirim!');
    }
}