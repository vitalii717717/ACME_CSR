<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Get user's donation summary for dashboard
     */
    public function myDonationSummary(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentYear = Carbon::now()->year;
        
        // Get YTD contributions
        $ytdContributions = Donation::where('user_id', $user->id)
            ->whereYear('created_at', $currentYear)
            ->whereIn('status', ['completed', 'succeeded'])
            ->sum('amount');
        
        // Get previous year for growth calculation
        $lastYearContributions = Donation::where('user_id', $user->id)
            ->whereYear('created_at', $currentYear - 1)
            ->whereIn('status', ['completed', 'succeeded'])
            ->sum('amount');
        
        $ytdGrowth = $lastYearContributions > 0 
            ? round((($ytdContributions - $lastYearContributions) / $lastYearContributions) * 100, 1)
            : 0;
        
        // Get average donation
        $avgDonation = Donation::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'succeeded'])
            ->avg('amount') ?? 0;
        
        // Get monthly donations for current year
        $monthlyDonations = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyDonations[] = Donation::where('user_id', $user->id)
                ->whereYear('created_at', $currentYear)
                ->whereMonth('created_at', $month)
                ->whereIn('status', ['completed', 'succeeded'])
                ->count();
        }
        
        // Get donation counts by type
        $recurringDonations = Donation::where('user_id', $user->id)
            ->where('is_recurring', true)
            ->whereIn('status', ['completed', 'succeeded'])
            ->count();
        
        $oneTimeDonations = Donation::where('user_id', $user->id)
            ->where('is_recurring', false)
            ->whereIn('status', ['completed', 'succeeded'])
            ->count();
        
        $pendingDonations = Donation::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        
        return response()->json([
            'ytdContributions' => (float) $ytdContributions,
            'ytdGrowth' => $ytdGrowth,
            'avgDonation' => (float) $avgDonation,
            'monthlyDonations' => $monthlyDonations,
            'recurringDonations' => $recurringDonations,
            'oneTimeDonations' => $oneTimeDonations,
            'pendingDonations' => $pendingDonations,
        ]);
    }
    
    /**
     * Get department leaderboard data
     */
    public function departmentLeaderboard(Request $request): JsonResponse
    {
        $currentYear = Carbon::now()->year;
        
        $departments = User::select('department')
            ->selectRaw('SUM(donations.amount) as total')
            ->selectRaw('COUNT(DISTINCT donations.campaign_id) as campaigns')
            ->selectRaw('COUNT(DISTINCT users.id) as participants')
            ->join('donations', 'users.id', '=', 'donations.user_id')
            ->whereIn('donations.status', ['completed', 'succeeded'])
            // Temporarily remove year filter to debug
            // ->whereYear('donations.created_at', $currentYear)
            ->whereNotNull('users.department')
            ->groupBy('users.department')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->department,
                    'total' => (float) $item->total,
                    'campaigns' => (int) $item->campaigns,
                    'participants' => (int) $item->participants
                ];
            });
        
        return response()->json($departments);
    }
    
    /**
     * Get top contributors leaderboard data
     */
    public function topContributors(Request $request): JsonResponse
    {
        $currentYear = Carbon::now()->year;
        $user = $request->user();
        
        // Get top 10 contributors
        $top10Contributors = User::select('users.id', 'users.name')
            ->selectRaw('SUM(donations.amount) as total')
            ->selectRaw('COUNT(DISTINCT donations.campaign_id) as campaigns')
            ->join('donations', 'users.id', '=', 'donations.user_id')
            ->whereIn('donations.status', ['completed', 'succeeded'])
            // Temporarily remove year filter to debug
            // ->whereYear('donations.created_at', $currentYear)
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'total' => (float) $item->total,
                    'campaigns' => (int) $item->campaigns
                ];
            });
        
        // Find current user's ranking
        $userRanking = null;
        if ($user) {
            // Get all contributors ordered by total to find user's rank
            $allContributors = User::select('users.id', 'users.name')
                ->selectRaw('SUM(donations.amount) as total')
                ->selectRaw('COUNT(DISTINCT donations.campaign_id) as campaigns')
                ->join('donations', 'users.id', '=', 'donations.user_id')
                ->whereIn('donations.status', ['completed', 'succeeded'])
                // Temporarily remove year filter to debug
                // ->whereYear('donations.created_at', $currentYear)
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total')
                ->get();
            
            // Find user's position in the ranking
            foreach ($allContributors as $index => $contributor) {
                if ($contributor->name === $user->name) {
                    $userRanking = [
                        'name' => $contributor->name,
                        'total' => (float) $contributor->total,
                        'campaigns' => (int) $contributor->campaigns,
                        'rank' => $index + 1
                    ];
                    break;
                }
            }
        }
        
        return response()->json([
            'top10' => $top10Contributors,
            'userRanking' => $userRanking
        ]);
    }
    
    /**
     * Get recommended campaigns for user
     */
    public function recommendedCampaigns(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // 1. Latest created campaign
        $latestCampaign = Campaign::where('status', 'active')
            ->whereNull('deleted_at')
            ->latest('created_at')
            ->first();
        
        // 2. Campaign with highest raised amount
        $highestRaisedCampaign = Campaign::select('campaigns.*')
            ->selectRaw('COALESCE(SUM(donations.amount), 0) as total_raised')
            ->leftJoin('donations', function($join) {
                $join->on('campaigns.id', '=', 'donations.campaign_id')
                     ->whereIn('donations.status', ['completed', 'succeeded']);
            })
            ->where('campaigns.status', 'active')
            ->whereNull('campaigns.deleted_at')
            ->groupBy('campaigns.id')
            ->orderByDesc('total_raised')
            ->first();
        
        // 3. Campaign most popular in user's department
        $departmentFavoriteCampaign = null;
        if ($user->department) {
            $departmentFavoriteCampaign = Campaign::select('campaigns.*')
                ->selectRaw('COUNT(DISTINCT donations.user_id) as department_donors')
                ->join('donations', function($join) {
                    $join->on('campaigns.id', '=', 'donations.campaign_id')
                         ->whereIn('donations.status', ['completed', 'succeeded']);
                })
                ->join('users', 'donations.user_id', '=', 'users.id')
                ->where('users.department', $user->department)
                ->where('campaigns.status', 'active')
                ->whereNull('campaigns.deleted_at')
                ->groupBy('campaigns.id')
                ->orderByDesc('department_donors')
                ->first();
        }
        
        // Group recommendation types by campaign (handle duplicates by merging types)
        $campaignMap = [];
        
        $candidateCampaigns = [
            ['type' => 'latest', 'campaign' => $latestCampaign],
            ['type' => 'highest_raised', 'campaign' => $highestRaisedCampaign],
            ['type' => 'department_favorite', 'campaign' => $departmentFavoriteCampaign],
        ];
        
        foreach ($candidateCampaigns as $candidate) {
            if ($candidate['campaign']) {
                $campaignId = $candidate['campaign']->id;
                
                if (isset($campaignMap[$campaignId])) {
                    // Add the new type to existing campaign
                    $campaignMap[$campaignId]['types'][] = $candidate['type'];
                } else {
                    // Add new campaign with this type
                    $campaignMap[$campaignId] = [
                        'campaign' => $candidate['campaign'],
                        'types' => [$candidate['type']]
                    ];
                }
            }
        }
        
        // Convert back to collection
        $campaignRecommendations = collect(array_values($campaignMap));
        
        // Calculate additional data for each campaign
        $recommendations = $campaignRecommendations->map(function($item) {
            $campaign = $item['campaign'];
            
            // Calculate raised amount
            $totalRaised = Donation::where('campaign_id', $campaign->id)
                ->whereIn('status', ['completed', 'succeeded'])
                ->sum('amount');
            
            // Calculate donors count
            $totalDonors = Donation::where('campaign_id', $campaign->id)
                ->whereIn('status', ['completed', 'succeeded'])
                ->distinct('user_id')
                ->count();
            
            // Calculate days remaining
            $daysLeft = $campaign->ends_at ? 
                max(0, now()->diffInDays($campaign->ends_at, false)) : 0;
            
            // Calculate progress percentage
            $progressPercentage = $campaign->goal_amount && $campaign->goal_amount > 0 ?
                min(100, round(($totalRaised / $campaign->goal_amount) * 100, 1)) : 0;
            
            return [
                'id' => $campaign->id,
                'title' => $campaign->title,
                'summary' => $campaign->summary,
                'description' => $campaign->description,
                'category' => $campaign->category,
                'department' => $campaign->department,
                'image_url' => $campaign->image_url,
                'goal_amount' => (float) $campaign->goal_amount,
                'raised' => (float) $totalRaised,
                'total_donors' => $totalDonors,
                'days_left' => $daysLeft,
                'progress_percentage' => $progressPercentage,
                'recommendation_types' => $item['types'],
                'created_at' => $campaign->created_at,
                'ends_at' => $campaign->ends_at,
            ];
        });
        
        return response()->json($recommendations);
    }
    
    /**
     * Debug method to check donation data
     */
    public function debugDonations(Request $request): JsonResponse
    {
        $user = $request->user();
        
        // Get all user's donations with details
        $userDonations = Donation::where('user_id', $user->id)
            ->with('campaign:id,title')
            ->select('id', 'campaign_id', 'amount', 'status', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Get status distribution
        $statusCounts = Donation::where('user_id', $user->id)
            ->selectRaw('status, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('status')
            ->get();
            
        // Get all unique statuses in database
        $allStatuses = Donation::distinct()->pluck('status');
        
        return response()->json([
            'user_info' => [
                'id' => $user->id,
                'name' => $user->name,
                'department' => $user->department
            ],
            'donations' => $userDonations,
            'status_distribution' => $statusCounts,
            'all_statuses_in_db' => $allStatuses,
            'total_count' => $userDonations->count(),
            'total_amount' => $userDonations->sum('amount')
        ]);
    }
    
    /**
     * Get recent activity feed for user
     */
    public function recentActivity(Request $request): JsonResponse
    {
        $user = $request->user();
        $limit = $request->get('limit', 10);
        $scope = $request->get('scope', 'all'); // 'all' or 'me'
        
        $activities = collect();
        
        // Get recent donations
        $donationsQuery = Donation::with(['campaign', 'user']);
        
        if ($scope === 'me') {
            $donationsQuery->where('user_id', $user->id);
        }
        
        $donations = $donationsQuery
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($donation) use ($user, $scope) {
                $isCurrentUser = $donation->user_id === $user->id;
                $donorName = $isCurrentUser ? 'You' : $donation->user->name;
                
                return [
                    'id' => 'd_' . $donation->id,
                    'type' => 'donations',
                    'title' => $donorName . " donated $" . number_format($donation->amount, 2) . " to " . $donation->campaign->title,
                    'description' => "Donation to support " . $donation->campaign->category . " campaign",
                    'time' => $donation->created_at->toISOString(),
                    'amount' => (float) $donation->amount,
                    'user_id' => $donation->user_id,
                    'user_name' => $donation->user->name,
                    'created_at' => $donation->created_at
                ];
            });
        
        $activities = $activities->merge($donations);
        
        // Get recent campaigns
        $campaignsQuery = Campaign::with('owner');
        
        if ($scope === 'me') {
            $campaignsQuery->where('owner_id', $user->id);
        }
        
        $campaigns = $campaignsQuery
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($campaign) use ($user, $scope) {
                $isCurrentUser = $campaign->owner_id === $user->id;
                $creatorName = $isCurrentUser ? 'You' : ($campaign->owner->name ?? 'Unknown');
                
                return [
                    'id' => 'c_' . $campaign->id,
                    'type' => 'campaigns',
                    'title' => $creatorName . " created campaign: " . $campaign->title,
                    'description' => "New " . $campaign->category . " campaign in " . $campaign->department . " department",
                    'time' => $campaign->created_at->toISOString(),
                    'user_id' => $campaign->owner_id,
                    'user_name' => $campaign->owner->name ?? 'Unknown',
                    'created_at' => $campaign->created_at
                ];
            });
        
        $activities = $activities->merge($campaigns);
        
        // Add achievement activities (simulated based on user donations)
        $userDonationCount = Donation::where('user_id', $user->id)
            ->whereIn('status', ['completed', 'succeeded'])
            ->count();
        
        $achievements = collect();
        
        if ($scope === 'all' || ($scope === 'me' && $userDonationCount > 0)) {
            if ($userDonationCount >= 1) {
                $achievements->push([
                    'id' => 'a_first_' . $user->id,
                    'type' => 'achievements',
                    'title' => ($scope === 'me' ? 'You' : $user->name) . " unlocked badge: First Donation",
                    'description' => "Achieved first donation milestone",
                    'time' => Carbon::now()->subDays(1)->toISOString(),
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'created_at' => Carbon::now()->subDays(1)
                ]);
            }
            
            if ($userDonationCount >= 5) {
                $achievements->push([
                    'id' => 'a_regular_' . $user->id,
                    'type' => 'achievements',
                    'title' => ($scope === 'me' ? 'You' : $user->name) . " unlocked badge: Regular Donor",
                    'description' => "Achieved 5+ donations milestone",
                    'time' => Carbon::now()->subDays(3)->toISOString(),
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'created_at' => Carbon::now()->subDays(3)
                ]);
            }
        }
        
        $activities = $activities->merge($achievements);
        
        // Sort by created_at and limit
        $activities = $activities->sortByDesc('created_at')->take($limit);
        
        return response()->json($activities->values());
    }
} 