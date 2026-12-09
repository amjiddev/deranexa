<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\TeamPageSettings;
use Illuminate\View\View;

class TeamController extends Controller
{
    /**
     * Display team page.
     */
    public function index(): View
    {
        $settings = TeamPageSettings::getInstance();
        $itemsPerPage = $settings->items_per_page ?? 12;

        $team = Team::active()
            ->ordered()
            ->paginate($itemsPerPage);

        return view('frontend.team', compact('team', 'settings'));
    }
}
