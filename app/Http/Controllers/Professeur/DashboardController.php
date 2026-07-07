<?php
namespace App\Http\Controllers\Professeur;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('professeur.dashboard');
    }
}