<?php

namespace App\Http\Controllers;

use App\Models\Materi; // Import the Materi model
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');  // Ensure only authenticated users can access
    }

    public function index()
    {
        // Get the authenticated user
        $user = auth()->user();

        // Fetch the materi data based on the user's kelas_id
        $materis = Materi::where('kelas_id', $user->kelas_id)->get();

        // Return the view with the materi data and user role
        return view('home', compact('materis'));
    }
}
