<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    public function store(Request $request) {

       $validate = $request->validate([
            "name" => "required|string|max:255",
            "budget" => "nullable|numeric",
            "start_date" => "required|date",
            "end_date" => "required|date|after_or_equal:start_date",
            "members" => "required|array",
            "members.*.id" => "required|exists:users,id",
            "members.*.role" => "required|string",
        ]);

        return DB::transaction(function () use ($validate) {

            $project = Project::create([
                "name" => $validate["name"],
                "budget" => $validate["budget"] ?? null,
                "start_date" => $validate["start_date"],
                "end_date" => $validate["end_date"],
                "pm_id" => auth()->id(),
                "status" => "planning",
            ]);

            foreach($validate["members"] as $member) {
                $project->users()->attach($member["id"],[
                   "role" => $member["role"],
                   "start_member" => now(),
                ]);
            }

            return response()->json([
              "message" => "created project success",
              "data" => $project->load("manager","users")
             ]);

        });
    }

    public function show($id) {

        $project = Project::with(["manager","users"])->findOrFail($id);

        return new \App\Http\Resources\ProjectResource($project);
    }
}
