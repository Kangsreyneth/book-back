<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowController extends Controller
{
    // Get all token borrows
    public function index() {
        $borrows = DB::table('borrows')->get();
        return response()->json($borrows);
    }

    // Add new token borrow
    public function store(Request $request) {
        $validated = $request->validate([
            'member' => 'required|string',
            'book' => 'required|string',
            'borrow_date' => 'required|date',
            'return_date' => 'nullable|date',
            'status' => 'required|in:Borrowed,Returned'
        ]);

        $id = DB::table('borrows')->insertGetId([
            'member' => $validated['member'],
            'book' => $validated['book'],
            'borrow_date' => $validated['borrow_date'],
            'return_date' => $validated['return_date'] ?? null,
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $borrow = DB::table('borrows')->where('id', $id)->first();

        return response()->json([
            'message' => 'Token borrow record added successfully',
            'data' => $borrow
        ]);
    }

    // Update a token borrow
    public function update(Request $request, $id) {
        $validated = $request->validate([
            'member' => 'sometimes|string',
            'book' => 'sometimes|string',
            'borrow_date' => 'sometimes|date',
            'return_date' => 'nullable|date',
            'status' => 'sometimes|in:Borrowed,Returned',
        ]);

        DB::table('borrows')
            ->where('id', $id)
            ->update(array_merge($validated, ['updated_at' => now()]));

        $borrow = DB::table('borrows')->where('id', $id)->first();

        return response()->json([
            'message' => 'Token borrow record updated successfully',
            'data' => $borrow
        ]);
    }

    // Delete a token borrow
    public function destroy($id) {
        DB::table('borrows')->where('id', $id)->delete();

        return response()->json([
            'message' => 'Token borrow record deleted successfully'
        ]);
    }
}
