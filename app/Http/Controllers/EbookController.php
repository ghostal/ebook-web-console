<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EbookController extends Controller
{
    public function index()
    {
        $ebooks = Storage::disk('s3-ebooks')->files();

        return new JsonResponse(['ebooks' => $ebooks]);
    }
}
