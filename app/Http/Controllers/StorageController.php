<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\File;


class StorageController extends Controller
{
    public function index()
    {
        $directories = Storage::allDirectories('public/Data');
        $files = Storage::allFiles('public/Data');

        return view('admin.storage.index', compact('directories', 'files'));
    }

    public function download($path): StreamedResponse
    {
        $path = "public/Data/" . $path;
        if (!Storage::exists($path)) {
            abort(404, "File not found.");
        }
        return Storage::download($path);
    }
}
