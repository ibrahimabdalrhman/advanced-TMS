<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    //
    public function create(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2',
            'description' => 'nullable|string|max:255',
        ]);

        $project = Project::create($data);

        $request->users()->projects()->attach($project->id, ['role' => 'admin']);

        return response()->json([
            'message' => 'Project created successfully',
            'project' => $project,
        ], 201);
    }

    public function edit(Request $request, $id)
    {

        $data = $request->validate([
            'name' => 'nullable|string|min:2|max:55',
            'description' => 'nullable|string|max:'
        ]);

        $role = $request->users()->projects()->findOrFail($id)->pivot->role;
        $canEdit = in_array($role, ['admin', 'manager']);
        if (!$canEdit) {
            return response()->json(
                [
                    'message' => 'You do not have permission to edit this project',
                ],
                403

            );
        }

        $project = Project::findOrFail($id);
        $project->update($data);
        return response()->json([
            'message' => 'Project updated successfully',
            'project' => $project,
        ], 200);
    }

    public function delete($id)
    {
        $projectUser = request()->users()->projects()->find($id);

        if (!$projectUser) {
            return response()->json([
                'message' => 'You are not part of this project',
            ], 404);
        }

        $role = request()->users()->projects()->findOrFail($id)->pivot->role;
        $canDelete = in_array($role, ['admin']);
        if (!$canDelete) {
            return response()->json(
                [
                    'message' => 'You do not have permission to Delete this project',
                ],
                403

            );
        }

        Project::findOrFail($id)->delete();

        return response()->json(['message' => 'project deleted successfully'],  200);
    }

    public function addUsers(Request $request, $id)
    {
        $request->validate([
            'users' => 'array',
            'users.*'=>'exists:users,id'
        ]);
        $role = $request->users()->projects()->findOrFail($id)->pivot->role;
        $canEdit = in_array($role, ['admin', 'manager']);
        if (!$canEdit) {
            return response()->json(
                [
                    'message' => 'You do not have permission to edit this project',
                ],
                403
            );
        }

        $project = Project::findOrFail($id);

        foreach( $request->users as $userId) {
            $project->users()->syncWithoutDetaching([
                $userId => ['role' => 'user']
            ]);
        }

        return response()->json([
            'message' => 'users added succssfully',
        ] , 200);
    }

    
}

