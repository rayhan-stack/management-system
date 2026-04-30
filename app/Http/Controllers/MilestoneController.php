<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Milestone;
use App\Http\Resources\MilestoneResource;

class MilestoneController extends Controller
{
    public function index(Request $request) {
      $query = Milestone::query();

        if($request->has("project_id")) {
            $query->where("project_id",$request->project_id);
        }

        $milestone = $query->with("project")->get();

        return MilestoneResource::collection($milestone);
    }

    public function store(Request $request) {
        $validate = $request->validate([
           "title" => "required|string|max:255",
           "status" =>  "required|string|in:on_started,on_progress,completed",
            "start_date" => "required|date",
            "end_date" => "required|date|after_or_equal:start_date",
            "project_id" => "required|exists:projects,id",
            "parent_id" => "nullable|exists:milestones,id",
            "description" => "required|string",
        ]);

        $milestone = Milestone::create($validate);

        return response()->json([
          "message" => "Milestone to create",
         "data" => new MilestoneResource($milestone->load("children")),
        ]);
    }

    public function show(Milestone $milestone) {
       return new MilestoneResource($milestone->load("project"));
    }

    public function update(Request $request,Milestone $milestone) {
        $validate = $request->validate([
           "description" => "sometimes|required|string:255",
            "status" => "sometimes|required|in:on_started,not_started,completed",
            "end_date" => "sometimes|required|date|after_or_equal:" . $milestone->start_date,
        ]);

        $milestone->update($validate);

        return response()->json([
           "message" => "milestone to update",
            "data" => new MilestoneResource($milestone),
        ]);
    }

    public function destroy(Milestone $milestone) {
        $milestone->delete();

        return response()->json([
            "message" => "milestone to delete"
        ]);
    }
}
