<?php

namespace App\Http\Controllers;

use App\Models\AboutMe;
use App\Models\AboutMePoint;
use App\Models\Contact;
use App\Models\HeroSection;
use App\Models\Mission;
use App\Models\NewsSection;
use App\Models\Purpose;
use App\Models\ServiceSection;
use App\Models\StatisticSection;
use App\Models\StatisticTagline;
use App\Models\StudyProgramSection;
use App\Models\Vision;

class HomeController extends Controller
{
    public function index()
    {
        $statistic_sections = StatisticSection::orderBy('id', 'desc')->take(3)->get();
        $hero_sections = HeroSection::orderBy('id', 'desc')->take(1)->get();
        $statistic_taglines = StatisticTagline::orderBy('id', 'desc')->take(1)->get();
        $study_programs = StudyProgramSection::all();
        $services = ServiceSection::all();
        $contacts = Contact::orderBy('id', 'desc')->take(1)->get();
        $about_me_points = AboutMePoint::orderBy('id', 'desc')->take(4)->get();
        $about_me = AboutMe::orderBy('id', 'desc')->take(1)->get();
        $visions = Vision::orderBy('id', 'desc')->take(1)->get();
        $purposes = Purpose::orderBy('id', 'desc')->take(1)->get();
        $missions = Mission::orderBy('id', 'desc')->take(5)->get();
        $news = NewsSection::orderBy('date', 'desc')->where('is_public', true)->paginate(12);

        return view('welcome', compact(
            'about_me_points',
            'purposes',
            'statistic_taglines',
            'statistic_sections',
            'about_me',
            'hero_sections',
            'study_programs',
            'services',
            'contacts',
            'visions',
            'missions',
            'news'
        ));
    }
}
