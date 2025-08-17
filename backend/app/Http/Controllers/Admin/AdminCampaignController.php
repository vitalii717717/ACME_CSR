<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\User;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminCampaignController extends Controller
{
    public function index(Request $request)
    {
        // Include soft deleted campaigns in admin panel for full visibility
        $q = Campaign::withTrashed()
            ->with(['owner:id,name'])
            ->withSum(['donations' => function($query) {
                $query->where('status', 'succeeded');
            }], 'amount');
        
        if ($s = $request->string('search')->toString()) {
            $q->where(function($qq) use ($s){
                $qq->where('title','like',"%$s%")
                   ->orWhere('description','like',"%$s%")
                   ->orWhereHas('owner', function($userQuery) use ($s) {
                       $userQuery->where('name', 'like', "%$s%");
                   });
            });
        }
        if ($status = $request->string('status')->toString()) $q->where('status', $status);
        if ($category = $request->string('category')->toString()) $q->where('category', $category);
        
        $campaigns = $q->orderBy('created_at', 'desc')->paginate($request->integer('per_page', 20));
        
        // Transform the data to include creator name and format amounts
        $campaigns->getCollection()->transform(function ($campaign) {
            $campaign->creator_name = $campaign->owner?->name ?? 'Unknown';
            $campaign->raised_amount = (float) ($campaign->donations_sum_amount ?? 0);
            return $campaign;
        });
        
        return $campaigns;
    }
    
    public function overview()
    {
        // Include soft deleted campaigns for admin visibility
        return [
            'active' => Campaign::withTrashed()->where('status', 'active')->count(),
            'paused' => Campaign::withTrashed()->where('status', 'paused')->count(),
            'expired' => Campaign::withTrashed()->where('status', 'expired')->count(),
            'deleted' => Campaign::withTrashed()->where('status', 'deleted')->count(),
        ];
    }
    
    public function updateStatus(Request $request, Campaign $campaign)
    {
        $request->validate([
            'status' => 'required|in:active,paused,expired,deleted'
        ]);
        
        $campaign->update(['status' => $request->status]);
        
        return response()->json([
            'message' => "Campaign status updated to {$request->status}",
            'campaign' => $campaign->load('owner:id,name')
        ]);
    }
    
    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'campaign_ids' => 'required|array',
            'campaign_ids.*' => 'integer|exists:campaigns,id',
            'status' => 'required|in:active,paused,expired,deleted'
        ]);
        
        $campaignIds = $request->input('campaign_ids');
        $status = $request->input('status');
        
        $updatedCount = Campaign::whereIn('id', $campaignIds)->update(['status' => $status]);
        
        return response()->json([
            'message' => "Successfully updated {$updatedCount} campaign(s) to {$status}",
            'updated_count' => $updatedCount
        ]);
    }
    
    public function destroy(Request $request)
    {
        $request->validate([
            'campaign_ids' => 'required|array',
            'campaign_ids.*' => 'integer|exists:campaigns,id'
        ]);
        
        $campaignIds = $request->input('campaign_ids');
        
        // Set status to deleted instead of actually deleting
        $updatedCount = Campaign::whereIn('id', $campaignIds)->update(['status' => 'deleted']);
        
        return response()->json([
            'message' => "Successfully deleted {$updatedCount} campaign(s)",
            'deleted_count' => $updatedCount
        ]);
    }
}