<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
// use Intervention\Image\ImageManager;
// use Intervention\Image\Drivers\Imagick\Driver;

class UploadController extends Controller
{
    /**
     * Upload and process campaign image
     */
    public function campaignImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        try {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            
            // Generate unique filename
            $filename = 'campaign_' . Str::random(16) . '.' . $extension;
            
            // TODO: Add image processing here when GD/Imagick extension is available
            // - Resize to 1200x675 (16:9 ratio)
            // - Crop to maintain aspect ratio
            // - Optimize file size
            
            // Save original file to public storage
            $path = 'campaigns/' . $filename;
            Storage::disk('public')->putFileAs('campaigns', $file, $filename);
            
            // Return the public URL with correct port
            $baseUrl = request()->getSchemeAndHttpHost(); // This will include the port
            $url = $baseUrl . '/storage/' . $path;
            
            return response()->json([
                'success' => true,
                'url' => $url,
                'filename' => $filename,
                'path' => $path
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload and process user avatar
     */
    public function avatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB max
        ]);

        try {
            $user = $request->user();
            $file = $request->file('avatar');
            $extension = $file->getClientOriginalExtension();
            
            // Generate unique filename with user ID
            $filename = 'avatar_' . $user->id . '_' . Str::random(8) . '.' . $extension;
            
            // Remove old avatar if exists
            if ($user->avatar) {
                $oldPath = str_replace('/storage/', '', parse_url($user->avatar, PHP_URL_PATH));
                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
            
            // TODO: Add image processing here when GD/Imagick extension is available
            // - Resize to 200x200 (1:1 ratio)
            // - Crop to maintain aspect ratio
            // - Optimize file size
            
            // Save file to public storage
            $path = 'avatars/' . $filename;
            Storage::disk('public')->putFileAs('avatars', $file, $filename);
            
            // Return the public URL with correct port
            $baseUrl = request()->getSchemeAndHttpHost(); // This will include the port
            $url = $baseUrl . '/storage/' . $path;
            
            // Update user's avatar URL in database
            $user->update(['avatar' => $url]);
            
            return response()->json([
                'success' => true,
                'url' => $url,
                'filename' => $filename,
                'path' => $path
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload avatar: ' . $e->getMessage()
            ], 500);
        }
    }
} 