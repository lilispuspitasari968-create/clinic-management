<?php

namespace App\Http\Controllers;

use App\Models\Specialist;
use Illuminate\Http\Request;

class SpecialistController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data'    => Specialist::with('doctors')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'description' => 'required|string',
        ]);

        $specialist = Specialist::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Specialist created',
            'data'    => $specialist
        ], 201);
    }

    public function show($id)
    {
        $specialist = Specialist::with('doctors')->find($id);

        if (!$specialist) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $specialist
        ]);
    }

    public function update(Request $request, $id)
    {
        $specialist = Specialist::find($id);

        if (!$specialist) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        $specialist->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Specialist updated',
            'data'    => $specialist
        ]);
    }

    public function destroy($id)
    {
        $specialist = Specialist::find($id);

        if (!$specialist) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        $specialist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Specialist deleted'
        ]);
    }
}