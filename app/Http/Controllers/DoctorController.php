<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data'    => Doctor::with('specialist')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string',
            'phone'          => 'required|string',
            'license_number' => 'required|string|unique:doctors',
            'specialist_id'  => 'required|exists:specialists,id',
        ]);

        $doctor = Doctor::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Doctor created',
            'data'    => $doctor->load('specialist')
        ], 201);
    }

    public function show($id)
    {
        $doctor = Doctor::with('specialist')->find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $doctor
        ]);
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        $request->validate([
            'license_number' => 'sometimes|unique:doctors,license_number,' . $id,
            'specialist_id'  => 'sometimes|exists:specialists,id',
        ]);

        $doctor->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Doctor updated',
            'data'    => $doctor->load('specialist')
        ]);
    }

    public function destroy($id)
    {
        $doctor = Doctor::find($id);

        if (!$doctor) {
            return response()->json([
                'success' => false,
                'message' => 'Not found'
            ], 404);
        }

        $doctor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Doctor deleted'
        ]);
    }
}