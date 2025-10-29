<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Member;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // get all members
        return Member::all();
    }
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'telephone' => 'required|string|max:20',
        'membership' => 'required|string|max:50',
        'joined_date' => 'nullable|date',
        'image' => 'nullable|image',
    ]);

    $imagePath = null;

    // Handle image upload if exists
    if ($request->hasFile('image') && $request->file('image')->isValid()) {
        $file = $request->file('image');
        $imageName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $imageName);
        $imagePath = url('uploads/' . $imageName);
        $validated['image'] = $imagePath;
    }

    $member = Member::create($validated);

    return response()->json([
        'status' => true,
        'message' => 'Member created successfully!',
        'data' => $member
    ], 201);
}



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Get only one member by ID
         $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        return response()->json($member, 200);
    }

    
    public function update(Request $request, $id)
    {
        $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        // Validate inputs (allow image file)
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'membership' => 'nullable|string|max:50',
            'joined_date' => 'nullable|date',
            'image' => 'nullable|image', // ✅ must be "image" not "string"
        ]);

        // Handle image upload if new file provided
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $imageName);
            $validated['image'] = url('uploads/' . $imageName);
        }

        // Update member info
        $member->update($validated);

        return response()->json($member, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $member = Member::find($id);

        if (!$member) {
            return response()->json(['message' => 'Member not found'], 404);
        }

        $member->delete();

        return response()->json(['message' => 'Member deleted successfully'], 200);
     }
}