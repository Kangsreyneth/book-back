<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{
    // Show all books
    public function index(Request $request)
    {
        $books = Book::where('user_id', $request->user()->id)->get();

        return response()->json([
            'message' => 'Books retrieved successfully',
            'data' => $books
        ], 200);
    }


    // Create new book
    public function store(Request $request)
    {
        $validated = $request->validate([
            'image' => 'nullable|image',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:100',
            'quantity' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            
            // 'user_id' => 'required|numeric'
        ]);

        // Upload image if exists
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/books'), $imageName);

            // Store full URL instead of relative path
            $validated['image'] = url('images/books/' . $imageName);
        }
        // ✅ Save logged-in user's ID
        $user_id = $request->user()->id;

        // ✅ Insert into DB manually
        $bookId = DB::table('books')->insertGetId([
            'image' => $validated['image'] ?? null,
            'title' => $validated['title'],
            'author' => $validated['author'],
            'category' => $validated['category'] ?? null,
            'isbn' => $validated['isbn'] ?? null,
            'quantity' => $validated['quantity'] ?? 0,
            'description' => $validated['description'] ?? null,
            'user_id' => $user_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Book created successfully',
            'book_id' => $bookId
        ], 201);
    }




    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        return response()->json([
            'message' => 'Book retrieved successfully',
            'data' => $book
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $book = DB::table('books')->where('id', $id)->first();
        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        $validated = $request->validate([
            'image' => 'nullable|image',
            'title' => 'nullable|string|max:255',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:100',
            'quantity' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Handle image upload if exists
        if ($request->hasFile('image')) {
            if (!empty($book->image) && file_exists(public_path(parse_url($book->image, PHP_URL_PATH)))) {
                @unlink(public_path(parse_url($book->image, PHP_URL_PATH)));
            }

            $imageName = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(public_path('images/books'), $imageName);
            $validated['image'] = url('images/books/' . $imageName);
        }

        // Only add updated_at if you want
        $validated['updated_at'] = now();

        // Update book
        DB::table('books')->where('id', $id)->update($validated);

        $updatedBook = DB::table('books')->where('id', $id)->first();

        return response()->json([
            'message' => 'Book updated successfully',
            'data' => $updatedBook
        ], 200);
    }

    public function destroy($id)
    {
        // Check if the book exists
        $book = DB::table('books')->where('id', $id)->first();

        if (!$book) {
            return response()->json(['message' => 'Book not found'], 404);
        }

        // Optional: delete image file from server if exists
        if (!empty($book->image) && file_exists(public_path(parse_url($book->image, PHP_URL_PATH)))) {
            @unlink(public_path(parse_url($book->image, PHP_URL_PATH)));
        }

        // Delete the book record
        DB::table('books')->where('id', $id)->delete();

        return response()->json(['message' => 'Book deleted successfully'], 200);
    }
}
