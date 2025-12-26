<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\City;
use App\Models\User;
use App\Models\Offer;
use App\Models\Client;
use App\Models\Course;
use App\Models\Article;
use App\Models\Country;
use App\Models\Research;
use App\Models\Consultation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $active_Clients = Client::where('status', '1')->count();
        $inactive_Clients = Client::where('status', '0')->count();
        $Clients = Client::count();
        $articles = Article::count();
        $researches = Research::count();
        $consultations = Consultation::count();
        $countries = Country::count();
        $cities = City::count();
        $offers = Offer::count();
        $users = User::count();
        $courses = Course::count();
        return view('welcome', get_defined_vars());
    }
}
