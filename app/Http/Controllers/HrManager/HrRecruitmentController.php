<?php


// 6. HrRecruitmentController.php
namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HrRecruitmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    public function index()
    {
        return view('hr_manager.recruitment.index');
    }

    public function jobs()
    {
        return view('hr_manager.recruitment.jobs');
    }

    public function createJob()
    {
        return view('hr_manager.recruitment.jobs.create');
    }

    public function candidates()
    {
        return view('hr_manager.recruitment.candidates');
    }

    public function interviews()
    {
        return view('hr_manager.recruitment.interviews');
    }
}