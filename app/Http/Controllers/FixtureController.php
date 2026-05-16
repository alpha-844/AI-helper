<?php

namespace App\Http\Controllers;

use App\Models\League;
use Illuminate\Http\Request;

class FixtureController extends Controller
{
    public function index()
    {
        // Fetch all leagues that have at least one fixture (or all leagues)
        // You can also fetch all leagues if you want to include leagues without fixtures.
        $leagues = League::orderBy('name')->get();

        return view('fixtures.index', compact('leagues'));
    }
}