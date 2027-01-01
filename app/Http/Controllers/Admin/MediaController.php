<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class MediaController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUpload
    ) {
    }

    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:10240'],
        ]);

        try {
            $stored = $this->imageUpload->upload($request->file('image'), 'content');
        } catch (Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'url' => ImageUploadService::resolveUrl($stored),
        ]);
    }
}
