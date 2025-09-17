<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\About;
use App\Models\Contract;
use App\Models\Portfolio;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $profiles = About::all();
        
        $portfolios = Portfolio::all();
        return view('welcome', compact('profiles', 'portfolios'));
    } 
    
    public function dashboard()
    {
        $total_about = About::count();
        $total_portfolio = Portfolio::count();
        $total_user = User::count();
        $total_message = Contract::count();

        return view('dashboard',
            compact(
                'total_about',
             'total_portfolio',
                'total_user',
                'total_message'
             )
        );
    }
}
