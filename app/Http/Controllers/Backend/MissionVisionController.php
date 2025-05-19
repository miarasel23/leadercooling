<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MissionVisionController extends Controller
{
    public function AddMissionVision()
    {
        return view('Backend.mission_vision.add_mission_vision');
    }

    public function AllMissionVision()
    {
        return view('Backend.mission_vision.all_mission_vision');
    }
}
