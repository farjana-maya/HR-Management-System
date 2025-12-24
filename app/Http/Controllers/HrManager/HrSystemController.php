<?php
// 8. HrSystemController.php
namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class HrSystemController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    public function index()
    {
        return view('hr_manager.system.index');
    }

    public function departments()
    {
        $departments = Department::latest()->paginate(15);
        return view('hr_manager.system.departments', compact('departments'));
    }

    public function designations()
    {
        return view('hr_manager.system.designations');
    }

    public function holidays()
    {
        return view('hr_manager.system.holidays');
    }

    public function leaveTypes()
    {
        return view('hr_manager.system.leave_types');
    }

    public function settings()
    {
        return view('hr_manager.system.settings');
    }
}