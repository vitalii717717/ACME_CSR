<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'department' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'department' => $request->department,
            'role' => 'employee', // Default role for new registrations
            'status' => 'active',
        ]);

        // Create token for API authentication
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'user' => $user,
            'token' => $token
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required']
        ]);

        if (! Auth::attempt($request->only('email','password'))) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $user = Auth::user();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();
        $user->unread_notifications_count = $user->unreadNotificationsCount();
        return ['user' => $user];
    }

    public function logout(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        $request->user()->currentAccessToken()->delete();
        
        return ['message' => 'Logged out successfully'];
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'],
            'employee_id' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'employee_id' => $request->employee_id,
            'bio' => $request->bio,
        ]);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user
        ]);
    }

    public function getUserDonations(Request $request)
    {
        $user = $request->user();
        
        $donations = $user->donations()
            ->with(['campaign:id,title,status'])
            ->orderBy('created_at', 'desc')
            ->limit(10) // Show last 10 donations
            ->get()
            ->map(function ($donation) {
                return [
                    'id' => $donation->id,
                    'campaignTitle' => $donation->campaign->title,
                    'amount' => $donation->amount,
                    'date' => $donation->created_at->toISOString(),
                    'status' => $donation->status
                ];
            });

        // Calculate donation stats
        $stats = [
            'totalDonated' => $user->donations()->sum('amount'),
            'campaignsSupported' => $user->donations()->distinct('campaign_id')->count(),
            'avgDonation' => $user->donations()->avg('amount') ?: 0,
            'donationsThisYear' => $user->donations()
                ->whereYear('created_at', now()->year)
                ->sum('amount')
        ];

        return response()->json([
            'donations' => $donations,
            'stats' => $stats
        ]);
    }

    public function getUserCampaigns(Request $request)
    {
        $user = $request->user();
        
        $campaigns = $user->ownedCampaigns()
            ->withSum('donations', 'amount')
            ->withCount('donations')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($campaign) {
                return [
                    'id' => $campaign->id,
                    'title' => $campaign->title,
                    'category' => $campaign->category,
                    'image' => $campaign->image,
                    'raised' => $campaign->donations_sum_amount ?: 0,
                    'goal' => $campaign->goal_amount,
                    'status' => $campaign->status,
                    'contributorCount' => $campaign->donations_count,
                    'createdAt' => $campaign->created_at->toISOString()
                ];
            });

        return response()->json([
            'campaigns' => $campaigns
        ]);
    }

    public function getNotifications(Request $request)
    {
        $user = $request->user();
        $notifications = $user->notifications()
            ->latest()
            ->paginate(20);

        return response()->json($notifications);
    }

    public function markNotificationAsRead(Request $request, $notificationId)
    {
        $user = $request->user();
        $notification = $user->notifications()->findOrFail($notificationId);
        
        $notification->markAsRead();

        return response()->json([
            'message' => 'Notification marked as read',
            'unread_count' => $user->unreadNotificationsCount()
        ]);
    }

    public function getNotificationPreferences(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'preferences' => $user->getNotificationPreferences()
        ]);
    }

    public function updateNotificationPreferences(Request $request)
    {
        $user = $request->user();
        
        $data = $request->validate([
            'email_notifications' => 'boolean',
            'campaign_updates' => 'boolean',
            'achievement_alerts' => 'boolean',
            'suspension_notifications' => 'boolean',
        ]);

        $user->update([
            'notification_preferences' => $data
        ]);

        return response()->json([
            'message' => 'Notification preferences updated successfully',
            'preferences' => $user->getNotificationPreferences()
        ]);
    }

    public function checkUserExists(Request $request)
    {
        // This endpoint will return 401 if token is invalid
        // But if we reach here, check if user actually exists in DB
        $tokenUserId = $request->user()->id ?? null;
        
        if (!$tokenUserId) {
            return response()->json([
                'error' => 'Invalid token',
                'message' => 'Authentication token is invalid',
                'deleted' => false
            ], 401);
        }

        // Check if user still exists in database
        $userExists = User::where('id', $tokenUserId)->exists();
        
        if (!$userExists) {
            return response()->json([
                'error' => 'User not found',
                'message' => 'Your account has been deleted',
                'deleted' => true
            ], 401);
        }

        return response()->json(['exists' => true]);
    }
}
