<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function indexMember(Request $request) {
        $tasks = Task::with(["milestone:id,name"])
            ->where("assigned_to",$request->user()->id)
            ->orderBy("priorty","desc")->get();

        return response()->json([
            "message" => "success",
            "count" => $tasks->count(),
            "data" => $tasks
        ]);

        // ambil data id,name dan sambungkan data
        // buat filter hanya user yang akses login yang diberi
        // buat urutan dari status priorty high ke low
        // beri response.
    }
     public function getStatusData(Request $request,$id) {
         $request->validate([
            "status" => [
                "required",
                "in:" . implode(",",Task::getAvailableStatus()),
              ]
        ]);

        $task = Task::where("id",$id)->where("assigned_to",$request->user()->id)->firstOrFail();

        if($task->status === Task::STATUS_COMPLETED) {
            return response()->json([
                "message" => "task telah selesai tidak dapat diubah lagi",
            ],422);
        }

        $task->update([
          "status" => $request->status
        ]);


      return response()->json([
          "status" => "success",
            "message" => "status tugas berhasil diperbarui" . $request->status,
            "data" => $task
         ],200);
    // deteksi keamanan data
    // logika bisnis task
    // update status
    // beri response
   }
}
