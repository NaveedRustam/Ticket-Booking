<?php

namespace App\Http\Controllers;

use App\Models\Matches;
use Illuminate\Http\Request;

use function PHPUnit\Framework\matches;
use Illuminate\Support\Facades\Http;

class MatchesController extends Controller
{



    public function index()
    {
        $response = Http::get('http://127.0.0.1:8001/api/teamall');

        $matches = $response->successful() ? $response->json('data') : [];

        return view('matche.show', compact('matches'));
    }
}


