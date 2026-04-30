<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Milestone;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function getStarted(Request $request) {

        $user = $request->user();
        $query = Milestone::query();

        if($user->role !== "pm") {
           $query->where("user_id",$user->id);
        }

        return response()->json([
        "total_milestone_saya" => (clone $query)->count(),
            "total_milestone_belumSelesai" => (clone $query)->where("status",Milestone::STATUS_PROGRESS)->count(),
            "total_milestone_selesai" => (clone $query)->where("status",Milestone::STATUS_COMPLETED)->count(),
        ]);
        //total milestone saya
        //total milestone berjalan
        // total milestone selesai
    }

    public function filterData(Request $request) {

        $query = Milestone::query();

        if($request->user()->role !== "pm") {
            $query->where("user_id",$request->user()->id);
        }

        if($request->has("status")) {
            $query->where("status",$request->status);
        }

        return response()->json([
            $query->with("project:id,name")->get()
        ]);
        // buat tempat simpan perintah
        // buat kemungkinan jika client
        //  atau user melakukan request
        // return response
    }
    public function timPerfomance() {

        $perfomance = DB::table("milestones")
            ->join("users","milestones.user_id","=","users.id")
            ->select("users.name",DB::raw("count(milestones.id) as total_milestones"),DB::raw("SUM(CASE WHEN milestones.status = 'completed' THEN 1 ELSE 0 END) as total_projek_selesai")
            )->groupBy("users.id","users.name")->get();

        return response()->json([
          $perfomance
        ]);
        // hubungkan tabel task
        // sambung tabel task dan tabel user
        // pilih kolom yang yang mau ditampilaj di akhir
        // kelompokam ornh sesuai projek
        // jalanlan dan beri response
    }

    public function downloadCsv(Request $request) {

        $user = $request->user();
        $query = Milestone::query();

        if($user->role !== "pm") {
          $query->where("user_id",$user->id);
        }

        $milestones = $query->get();

        $headers = [
           "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment;filename=report.csv",
        ];
        $callback = function() use($milestones) {
            $file = fopen("php://output","w");
            fputcsv($file,["ID","Milestone","Status","Deadline"]);
            foreach($milestones as $milestone) {
             fputcsv($file,[$milestone->id,$milestone->title,$milestone->status,$milestone->end_date]);
            }
            fclose($file);
};
    return response()->stream($callback,200,$headers);

        // ambil semua data milestone
        // atur kode Http content
        // buat file
        //  beri response
    }
}
