<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use IlluminateSupport\Facades\Validator;

class BookController extends Controller {

    public function index(Request $request) {
        $validator = Validator::make($request->all(), [
            'paginate' => 'nullable|integer|min:1|max:10'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'data' => [
                    'errors' => $validator->errors()
                ]
            ], 422);
        }


        $paginate = $request->paginate ?? 1;
        $books = Book::paginate($paginate);

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function search(Request $request) {
        $title = $request->title;

        $books = Book::where('title', 'like', "%{$title}%")->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function filterByYear(Request $request) {
        $year = $request->year;

        $books = Book::where('year', $year)->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function filterByPublisherAndAuthor(Request $request) {
        $publisher = $request->publisher;
        $author = $request->author;

        $books = Book::where('publisher', $publisher)
                    ->where('author', $author)
                    ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function filterByRange(Request $request) {
        $start = $request->start;
        $end = $request->end;

        $books = Book::whereBetween('year', [$start, $end])->get();

        return response()->json([
            'success' => true,
            'message' => 'Data retrieved successfully',
            'data' => $books
        ]);
    }

    public function sortByYear(Request $request) {
        $order = $request->order ?? 'asc'; 

        if (!in_array(strtolower($order), ['asc', 'desc'])) {
            return response()->json([
                'success' => false,
            ], 400);
        }

        $books = Book::orderBy('year', $order)->get();

        return response()->json([
            'success' => true,
            'data' => $books
        ]);
    }

}
