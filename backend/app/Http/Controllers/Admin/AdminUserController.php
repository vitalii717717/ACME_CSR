<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Campaign;
use App\Models\Notification;
use App\Mail\AccountDeletionMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $q = User::query();
        if ($s = $request->string('search')->toString()) {
            $q->where(function($qq) use ($s){
                $qq->where('name','like',"%$s%")->orWhere('email','like',"%$s%");
            });
        }
        if ($d = $request->string('department')->toString()) $q->where('department',$d);
        if ($r = $request->string('role')->toString()) $q->where('role',$r);
        if ($st = $request->string('status')->toString()) $q->where('status',$st);

        $users = $q->orderBy('name')->paginate($request->integer('per_page', 20));
        
        // Add lastActivity to each user
        $users->getCollection()->transform(function ($user) {
            $user->lastActivity = $this->getLastActivity($user);
            return $user;
        });
        
        return $users;
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'role' => 'sometimes|in:SuperManager,admin,manager,employee',
            'department' => 'sometimes|string|max:100|nullable',
            'status' => 'sometimes|in:active,suspended,Active,Suspended',
            'suspension_message' => 'sometimes|string|max:500',
        ]);
        
        // Check if user is being suspended and create in-platform notification
        $wasSuspended = false;
        $wasUnsuspended = false;
        
        if (isset($data['status'])) {
            $newStatus = strtolower($data['status']);
            $currentStatus = strtolower($user->status);
            
            // User is being suspended
            if ($newStatus === 'suspended' && $currentStatus !== 'suspended') {
                $wasSuspended = true;
                $suspensionMessage = $data['suspension_message'] ?? 'Your account has been suspended by an administrator.';
                
                // Create in-platform notification for suspension
                $this->createSuspensionNotification($user, $suspensionMessage);
                
                // Pause all active campaigns owned by this user
                $this->pauseUserCampaigns($user->id);
            }
            
            // User is being unsuspended (suspension lifted)
            if ($currentStatus === 'suspended' && $newStatus === 'active') {
                $wasUnsuspended = true;
                
                // Create in-platform notification for unsuspension
                $this->createUnsuspensionNotification($user);
                
                // Resume all paused campaigns owned by this user
                $this->resumeUserCampaigns($user->id);
            }
        }
        
        $user->update($data);
        
        $response = $user->only(['id','name','email','role','department','status']);
        if ($wasSuspended) {
            $response['notification_sent'] = 'suspension';
        }
        if ($wasUnsuspended) {
            $response['notification_sent'] = 'unsuspension';
        }
        
        return $response;
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'integer|exists:users,id',
            'deletion_reason' => 'sometimes|string|max:500'
        ]);

        $userIds = $request->input('user_ids');
        $currentUserId = $request->user()->id;
        $deletionReason = $request->input('deletion_reason', 'Your account has been removed from the platform by an administrator.');

        // Prevent deleting the current user
        $userIds = array_filter($userIds, fn($id) => $id !== $currentUserId);

        if (empty($userIds)) {
            return response()->json(['message' => 'Cannot delete current user or no valid users selected'], 400);
        }

        // Get users before deletion to send emails and revoke tokens
        $usersToDelete = User::whereIn('id', $userIds)->get();
        
        // Send deletion emails, revoke tokens, and disable campaigns
        foreach ($usersToDelete as $user) {
            $this->sendDeletionEmail($user, $deletionReason);
            
            // Revoke all access tokens for this user to force logout
            $user->tokens()->delete();
            
            // Disable all campaigns owned by this user
            $this->disableUserCampaigns($user->id);
        }

        $deletedCount = User::whereIn('id', $userIds)->delete();

        return response()->json([
            'message' => "Successfully deleted {$deletedCount} user(s) and sent email notifications",
            'deleted_count' => $deletedCount
        ]);
    }

    private function getLastActivity(User $user): string
    {
        // Check latest donation
        $latestDonation = $user->donations()->latest()->first();
        
        // Check latest campaign creation/update
        $latestCampaign = $user->ownedCampaigns()->latest('updated_at')->first();
        
        $lastActivityTime = null;
        
        if ($latestDonation && $latestCampaign) {
            $lastActivityTime = max($latestDonation->created_at, $latestCampaign->updated_at);
        } elseif ($latestDonation) {
            $lastActivityTime = $latestDonation->created_at;
        } elseif ($latestCampaign) {
            $lastActivityTime = $latestCampaign->updated_at;
        } else {
            // Fallback to user registration time
            $lastActivityTime = $user->created_at;
        }
        
        return $lastActivityTime->diffForHumans();
    }

    private function createSuspensionNotification(User $user, string $message): void
    {
        try {
            // Check if user has suspension notifications enabled
            if (!$user->isNotificationEnabled('suspension')) {
                \Log::info('Suspension notification skipped - user has disabled notifications', [
                    'user_id' => $user->id
                ]);
                return;
            }

            $adminUser = request()->user();
            
            // Create in-platform notification for suspended user
            Notification::create([
                'user_id' => $user->id,
                'type' => 'suspension',
                'title' => 'Account Suspended',
                'message' => $message,
                'metadata' => [
                    'suspended_by' => $adminUser->name,
                    'suspended_by_id' => $adminUser->id,
                    'suspended_at' => now()->toISOString()
                ]
            ]);

            \Log::info('Account Suspension Notification Created', [
                'user_id' => $user->id,
                'suspended_by' => $adminUser->name,
                'message' => $message
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to create suspension notification', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function createUnsuspensionNotification(User $user): void
    {
        try {
            // Check if user has suspension notifications enabled
            if (!$user->isNotificationEnabled('unsuspension')) {
                \Log::info('Unsuspension notification skipped - user has disabled notifications', [
                    'user_id' => $user->id
                ]);
                return;
            }

            $adminUser = request()->user();
            
            // Create in-platform notification for unsuspension
            Notification::create([
                'user_id' => $user->id,
                'type' => 'unsuspension',
                'title' => 'Account Reactivated',
                'message' => 'Good news! Your account suspension has been lifted. You can now create campaigns and make donations again. Thank you for your patience.',
                'metadata' => [
                    'unsuspended_by' => $adminUser->name,
                    'unsuspended_by_id' => $adminUser->id,
                    'unsuspended_at' => now()->toISOString()
                ]
            ]);

            \Log::info('Account Unsuspension Notification Created', [
                'user_id' => $user->id,
                'unsuspended_by' => $adminUser->name
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to create unsuspension notification', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function sendDeletionEmail(User $user, string $reason): void
    {
        try {
            $adminUser = request()->user();
            
            // Send actual email
            Mail::to($user->email)->send(new AccountDeletionMail(
                $user->name,
                $reason,
                $adminUser->name,
                'ACME CSR Portal',
                'support@acme.com'
            ));

            \Log::info('Account Deletion Email Sent', [
                'to' => $user->email,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'deletion_reason' => $reason,
                'deleted_by' => $adminUser->name
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Failed to send deletion email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            
            // Fall back to logging if email fails
            \Log::info('Account Deletion Email (Fallback Log)', [
                'to' => $user->email,
                'user_id' => $user->id,
                'user_name' => $user->name,
                'deletion_reason' => $reason,
                'deleted_by' => $adminUser->name,
                'company_name' => 'ACME CSR Portal',
                'support_email' => 'support@acme.com'
            ]);
        }
    }

    /**
     * Pause all active campaigns owned by a user (when user is suspended)
     */
    private function pauseUserCampaigns(int $userId): int
    {
        $updatedCount = Campaign::where('owner_id', $userId)
            ->where('status', 'active')
            ->update(['status' => 'paused']);
            
        \Log::info('User campaigns paused due to suspension', [
            'user_id' => $userId,
            'campaigns_paused' => $updatedCount
        ]);
        
        return $updatedCount;
    }

    /**
     * Resume all paused campaigns owned by a user (when user is unsuspended)
     */
    private function resumeUserCampaigns(int $userId): int
    {
        $updatedCount = Campaign::where('owner_id', $userId)
            ->where('status', 'paused')
            ->update(['status' => 'active']);
            
        \Log::info('User campaigns resumed after unsuspension', [
            'user_id' => $userId,
            'campaigns_resumed' => $updatedCount
        ]);
        
        return $updatedCount;
    }

    /**
     * Disable all campaigns owned by a user (when user is deleted)
     */
    private function disableUserCampaigns(int $userId): int
    {
        $updatedCount = Campaign::where('owner_id', $userId)
            ->whereIn('status', ['active', 'paused'])
            ->update(['status' => 'disabled']);
            
        \Log::info('User campaigns disabled due to account deletion', [
            'user_id' => $userId,
            'campaigns_disabled' => $updatedCount
        ]);
        
        return $updatedCount;
    }
}
