<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function index(Request $request)
    {
        try {
            $files = File::all();
        } catch (\Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 500);
        }

        return response()->json($files, 200);
    }

    public function show(Request $request, $id)
    {
        try {
            $file = File::findOrFail($id);
        } catch (\Exception $exception) {
            return response()->json(['error' => $exception->getMessage()], 404);
        }

        return response()->json($file, 200);
    }
}
