<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{

    public function index()
    {
        // Optionally filter by user if needed
        $reports = Report::all();
        return response()->json([
            'status' => 'success',
            'data' => $reports
        ]);
    }

    /**
     * Store a newly created report in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_month' => 'required|date',
            'total_borrowed' => 'required|integer',
            'most_borrowed_book' => 'required|string|max:255',
            'most_active_member' => 'required|string|max:255',
            'late_returns' => 'required|integer',
            'new_members' => 'required|integer',
        ]);

        $report = Report::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Report created successfully',
            'data' => $report
        ], 201);
    }

    /**
     * Display the specified report.
     */
    // public function show(string $id)
    // {
    //     $report = Report::findOrFail($id);

    //     return response()->json([
    //         'status' => 'success',
    //         'data' => $report
    //     ]);
    // }

    /**
     * Update the specified report.
     */
    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'report_month' => 'sometimes|date',
            'total_borrowed' => 'sometimes|integer',
            'most_borrowed_book' => 'sometimes|string|max:255',
            'most_active_member' => 'sometimes|string|max:255',
            'late_returns' => 'sometimes|integer',
            'new_members' => 'sometimes|integer',
        ]);

        $report->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Monthly report updated successfully',
            'data' => $report
        ]);
    }

    /**
     * Remove the specified report.
     */
    public function destroy(string $id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Monthly report deleted successfully'
        ]);
    }
}
