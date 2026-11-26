<?php

namespace App\Http\Controllers;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserCollectionController extends Controller
{
    public function index(User $user): AnonymousResourceCollection
    {
        $collection = $user->media()->get();

        return MediaResource::collection($collection);
    }

    public function store(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'media_id' => ['required', 'integer', 'exists:media,id'],
        ]);

        $mediaId = $validated['media_id'];

        if ($user->media()->where('media.id', $mediaId)->exists()) {
            return response()->json([
                'message' => 'Media sudah ada di koleksi pengguna.',
            ], 409);
        }

        $user->media()->attach($mediaId);

        return response()->json([
            'message' => 'Media berhasil ditambahkan ke koleksi pengguna.',
        ], 201);
    }

    public function destroy(User $user, Media $media): JsonResponse
    {
        $detached = $user->media()->detach($media->id);

        if ($detached === 0) {
            return response()->json([
                'message' => 'Media tidak ada di dalam koleksi pengguna.',
            ], 404);
        }

        return response()->json([
            'message' => 'Media berhasil dihapus dari koleksi pengguna.',
        ], 200);
    }
}
