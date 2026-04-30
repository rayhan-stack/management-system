<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Http\Controllers\Controller;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index() {
        $sumarry = Project::selectRaw("MONTH(start_date) as tahun,YEAR(start_date) as bulan,COUNT(*) as total_project,SUM(budget) as total_anggaran")
        ->groupBy("tahun","bulan")->orderBy("tahun","desc")->orderBy("bulan","desc")->get();

            return response()->json([
              "message" => "Laporan Bulanan to create",
              "status" => "success",
              "data" => $sumarry,
            ]);
    }
    public function show($bulan, $tahun) {
        $project = Project::whereMonth("start_date",$bulan)
        ->whereYear("start_date",$tahun)->with(["tasks,milestones"])->get();


        $stats = [
            "total_project" => $project->count(),
            "total_anggaran" => $project->sum(),
            "status_planing" => $project->where("status","planning")->count(),
        ];

        return response()->json([
          "status" => "success",
          "data" => $project ,
          "meta" => $stats ,
        ]);
    }
}
