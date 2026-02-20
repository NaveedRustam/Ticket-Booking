<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WelcomeController extends Controller
{
 public function all(Request $request)
{
    $matchesResponse = Http::get('http://127.0.0.1:8001/api/teamall');
    $matches = $matchesResponse->successful() ? $matchesResponse->json('data') : [];

    $teamsResponse = Http::get('http://127.0.0.1:8001/api/leagall');
    $team = $teamsResponse->successful() ? $teamsResponse->json('data') : [];

    $stadiumsResponse = Http::get('http://127.0.0.1:8001/api/stadiumall');
    $stadium = $stadiumsResponse->successful() ? $stadiumsResponse->json('data') : [];

    $filteredMatches = collect($matches)->filter(function ($match) use ($request) {
        $teamFilter = $request->team;
        $stadiumFilter = $request->stadium;

        $homeTeam = $match['team-home'];
        $awayTeam = $match['team-away'];
        $matchStadium = $match['location'];

        $teamMatch = !$teamFilter || $homeTeam === $teamFilter || $awayTeam === $teamFilter;
        $stadiumMatch = !$stadiumFilter || $matchStadium === $stadiumFilter;


        return $teamMatch && $stadiumMatch;
    });
    return view('welcome', [
        'matches' => $filteredMatches,
        'team' => $team,
        'stadium' => $stadium,
    ]);
}


}




