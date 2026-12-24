<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CadetProgram;
use App\Models\Task;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard(){
        $crews = DB::table('crews')->get();
        $notifications = auth()->user()
            ->unreadNotifications()
            ->latest()
            ->take(5)
            ->get();

        $cadet = CadetProgram::where('status', 'active')->first();
        if(!$cadet){
            $cadet = CadetProgram::orderBy('id','desc')->first();
        }
        $vacancy = Vacancy::where('status', 'open')->first();
        $onboard_counts = DB::table('crews')->where('status', 'onboarded')->count();
        $document_corrections = DB::table('crews')->where('status', 'document_correction')->count();
        $tasks = Task::with('crew:id,full_name,crew_id')
                ->latest()
                ->take(5)
                ->get();
            
        return view('admin.dashboard', compact('crews', 'notifications', 'cadet', 'vacancy', 'onboard_counts', 'document_corrections','tasks'));
    }
}
