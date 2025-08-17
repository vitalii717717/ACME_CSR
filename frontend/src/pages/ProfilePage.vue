<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Profile Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
      <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex flex-col md:flex-row items-center gap-6">
          <!-- Profile Picture -->
          <div class="relative">
            <div class="border-4 border-white shadow-xl rounded-full">
              <Avatar 
                :src="profileData.avatar"
                :name="profileData.name"
                size="2xl"
                clickable
                show-edit-overlay
                @click="showAvatarUpload = true"
              />
            </div>
          </div>

          <!-- Basic Info -->
          <div class="text-center md:text-left flex-1">
            <h1 class="text-3xl font-bold mb-2">{{ profileData.name }}</h1>
            <p class="text-blue-100 mb-1">{{ profileData.role }} • {{ profileData.department }}</p>
            <p class="text-blue-200 text-sm mb-4">{{ profileData.email }}</p>
            
            <!-- Quick Stats -->
            <div class="flex flex-wrap justify-center md:justify-start gap-6">
              <div class="text-center">
                <div class="text-2xl font-bold">{{ formatCurrency(donationStats.totalDonated) }}</div>
                <div class="text-sm text-blue-200">Total Donated</div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-bold">{{ donationStats.campaignsSupported }}</div>
                <div class="text-sm text-blue-200">Campaigns Supported</div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-bold">{{ userCampaigns.length }}</div>
                <div class="text-sm text-blue-200">Campaigns Created</div>
              </div>
              <div class="text-center">
                <div class="text-2xl font-bold">{{ achievements.length }}</div>
                <div class="text-sm text-blue-200">Achievements</div>
              </div>
            </div>
          </div>

          <!-- Edit Profile Button -->
          <button
            @click="showEditProfile = true"
            class="bg-white text-blue-600 px-6 py-2 rounded-lg font-medium hover:bg-gray-50 transition-colors"
          >
            Edit Profile
          </button>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-6xl mx-auto px-4 py-8">
      <div class="grid gap-8 lg:grid-cols-3">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-8">
          <!-- Personal Information -->
          <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
              Personal Information
            </h2>
            
            <div class="grid gap-4 md:grid-cols-2">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.name }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.email }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Department</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.department }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.role }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.phone || 'Not provided' }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.employeeId || 'Not provided' }}</div>
              </div>
              <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                <div class="p-3 bg-gray-50 rounded-lg">{{ profileData.bio || 'No bio provided yet.' }}</div>
              </div>
            </div>
          </div>

          <!-- Notifications Section -->
          <div v-if="authStore.user?.status?.toLowerCase() === 'suspended' || notifications.length > 0 || authStore.user?.unread_notifications_count > 0" class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5l-5-5h5V12h-5l5-5l5 5h-5v5z"></path>
              </svg>
              Notifications
              <span v-if="unreadCount > 0" class="bg-red-500 text-white text-xs px-2 py-1 rounded-full">{{ unreadCount }}</span>
            </h2>
            
            <!-- Suspension Warning (if suspended) -->
            <div v-if="authStore.user?.status?.toLowerCase() === 'suspended'" class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
              <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-red-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.966-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
                <div>
                  <h3 class="font-semibold text-red-800 mb-1">Account Suspended</h3>
                  <p class="text-red-700 text-sm mb-2">Your account is currently suspended. You cannot create campaigns or make donations while suspended.</p>
                  <p class="text-red-600 text-sm">Please check your notifications below for more details or contact support if you need assistance.</p>
                </div>
              </div>
            </div>
            
            <!-- Notifications List -->
            <div class="h-96 border border-gray-200 rounded-lg overflow-hidden flex flex-col relative">
              <!-- Loading State -->
              <div v-if="notificationsLoading" class="flex-1 flex items-center justify-center">
                <div class="text-center">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                  <p class="text-gray-500 mt-2">Loading notifications...</p>
                </div>
              </div>
              
              <!-- Empty State -->
              <div v-else-if="notifications.length === 0" class="flex-1 flex items-center justify-center">
                <div class="text-center text-gray-500">
                  <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2M4 13h2m13-8V4a1 1 0 00-1-1H7a1 1 0 00-1 1v1m0 0V4a2 2 0 012-2h6a2 2 0 012 2v1M7 7h10"></path>
                  </svg>
                  <p>No notifications yet</p>
                </div>
              </div>
              
              <!-- Notifications Content -->
              <div v-else class="flex-1 overflow-y-auto" ref="notificationsContainer">
                <div class="p-4 space-y-3">
                  <div 
                    v-for="notification in notifications" 
                    :key="notification.id"
                    :class="[
                      'p-4 border rounded-lg transition-all cursor-pointer',
                      notification.read_at 
                        ? 'bg-gray-50 border-gray-200' 
                        : getNotificationStyle(notification.type)
                    ]"
                    @click="markAsRead(notification)"
                  >
                    <div class="flex items-start gap-3">
                      <div class="flex-shrink-0">
                        <div :class="[
                          'w-3 h-3 rounded-full',
                          notification.read_at ? 'bg-gray-400' : getNotificationDotColor(notification.type)
                        ]"></div>
                      </div>
                      <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                          <h4 :class="[
                            'font-medium',
                            notification.read_at ? 'text-gray-700' : 'text-gray-900'
                          ]">{{ notification.title }}</h4>
                          <span class="text-xs text-gray-500">{{ formatTimeAgo(notification.created_at) }}</span>
                        </div>
                        <p :class="[
                          'text-sm',
                          notification.read_at ? 'text-gray-600' : 'text-gray-800'
                        ]">{{ notification.message }}</p>
                        
                        <!-- Metadata (admin who sent it, etc.) -->
                        <div v-if="notification.metadata && (notification.metadata.suspended_by || notification.metadata.unsuspended_by)" class="mt-2 text-xs text-gray-500">
                          {{ notification.type === 'suspension' ? 'Sent by' : 'Reactivated by' }}: {{ notification.metadata.suspended_by || notification.metadata.unsuspended_by }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Load More Button (inside scrollable area, at bottom) -->
                <div v-if="hasMoreNotifications" class="p-4 border-t bg-gray-50">
                  <button 
                    @click="loadMoreNotifications"
                    :disabled="notificationsLoading"
                    class="w-full px-4 py-2 text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-100 rounded-lg transition-colors"
                  >
                    {{ notificationsLoading ? 'Loading...' : 'Load More' }}
                  </button>
                </div>
              </div>
              
              <!-- Scroll Indicator -->
              <div v-if="notifications.length > 3" class="absolute bottom-4 right-4 bg-blue-100 text-blue-600 text-xs px-2 py-1 rounded-full opacity-75 pointer-events-none">
                Scroll for more
              </div>
            </div>
          </div>

          <!-- Donation History -->
          <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
              </svg>
              Donation History
            </h2>
            
            <!-- Donation Stats -->
            <div class="grid gap-4 md:grid-cols-4 mb-6">
              <div class="bg-green-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-green-700">{{ formatCurrency(donationStats.totalDonated) }}</div>
                <div class="text-sm text-green-600">Total Donated</div>
              </div>
              <div class="bg-blue-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-blue-700">{{ donationStats.campaignsSupported }}</div>
                <div class="text-sm text-blue-600">Campaigns</div>
              </div>
              <div class="bg-purple-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-purple-700">{{ formatCurrency(donationStats.avgDonation) }}</div>
                <div class="text-sm text-purple-600">Avg Donation</div>
              </div>
              <div class="bg-orange-50 p-4 rounded-lg">
                <div class="text-2xl font-bold text-orange-700">{{ formatCurrency(donationStats.donationsThisYear) }}</div>
                <div class="text-sm text-orange-600">This Year</div>
              </div>
            </div>

            <!-- Recent Donations -->
            <div class="space-y-3">
              <h3 class="font-medium text-gray-900">Recent Donations</h3>
              <div v-if="recentDonations.length === 0" class="text-center py-8 text-gray-500">
                <p>No donations yet</p>
              </div>
              <div v-else class="space-y-3">
                <div 
                  v-for="donation in recentDonations" 
                  :key="donation.id"
                  class="flex items-center justify-between p-4 bg-gray-50 rounded-lg"
                >
                  <div class="flex-1">
                    <div class="font-medium text-gray-900">{{ donation.campaignTitle }}</div>
                    <div class="text-sm text-gray-500">{{ formatDate(donation.date) }}</div>
                  </div>
                  <div class="text-right">
                    <div class="font-semibold text-green-600">{{ formatCurrency(donation.amount) }}</div>
                    <div class="text-xs text-gray-500 capitalize">{{ donation.status }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- My Campaigns -->
          <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path>
              </svg>
              My Campaigns
              <span class="bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full">{{ userCampaigns.length }}</span>
            </h2>
            
            <div v-if="userCampaigns.length === 0" class="text-center py-8 text-gray-500">
              <p class="mb-4">You haven't created any campaigns yet</p>
              <RouterLink 
                to="/campaign-creation-wizard" 
                class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"
              >
                Create Your First Campaign
              </RouterLink>
            </div>
            <div v-else class="grid gap-4 md:grid-cols-2">
              <div 
                v-for="campaign in userCampaigns" 
                :key="campaign.id"
                class="border rounded-lg p-4 hover:shadow-md transition-shadow"
              >
                <div class="flex items-start gap-3">
                  <img 
                    :src="campaign.image || '/api/placeholder/60/60'" 
                    :alt="campaign.title"
                    class="w-12 h-12 rounded-lg object-cover"
                  />
                  <div class="flex-1 min-w-0">
                    <h4 class="font-medium text-gray-900 truncate">{{ campaign.title }}</h4>
                    <p class="text-sm text-gray-500">{{ campaign.category }}</p>
                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-500">
                      <span>{{ formatCurrency(campaign.raised) }} raised</span>
                      <span class="capitalize">{{ campaign.status }}</span>
                    </div>
                  </div>
                </div>
                <div class="mt-3">
                  <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="bg-purple-600 h-2 rounded-full transition-all duration-300"
                      :style="{ width: `${Math.min(100, (campaign.raised / campaign.goal) * 100)}%` }"
                    ></div>
                  </div>
                  <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>{{ Math.round((campaign.raised / campaign.goal) * 100) }}% funded</span>
                    <span>{{ campaign.daysLeft > 0 ? `${campaign.daysLeft} days left` : 'Ended' }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-8">
          <!-- Achievements -->
          <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
              </svg>
              Achievements
              <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">{{ achievements.length }}</span>
            </h2>
            
            <div v-if="achievements.length === 0" class="text-center py-8 text-gray-500">
              <p>No achievements yet</p>
              <p class="text-sm">Start donating to earn badges!</p>
            </div>
            <div v-else class="space-y-3">
              <div 
                v-for="achievement in achievements" 
                :key="achievement.id"
                class="flex items-center gap-3 p-3 bg-yellow-50 rounded-lg"
              >
                <div class="w-10 h-10 bg-yellow-500 rounded-full flex items-center justify-center text-white font-bold">
                  {{ achievement.icon }}
                </div>
                <div class="flex-1">
                  <div class="font-medium text-gray-900">{{ achievement.title }}</div>
                  <div class="text-sm text-gray-600">{{ achievement.description }}</div>
                  <div class="text-xs text-gray-500">{{ formatDate(achievement.earnedAt) }}</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Account Settings -->
          <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-xl font-semibold mb-6 flex items-center gap-2">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
              Settings
            </h2>
            
            <div class="space-y-4">
              <!-- Notification Settings -->
              <div>
                <h3 class="font-medium mb-3">Notifications</h3>
                <div class="space-y-2">
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Email notifications</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.emailNotifications"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Campaign updates</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.campaignUpdates"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Achievement alerts</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.achievementAlerts"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Suspension notifications</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.suspensionNotifications"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                </div>
              </div>

              <!-- Privacy Settings -->
              <div class="border-t pt-4">
                <h3 class="font-medium mb-3">Privacy</h3>
                <div class="space-y-2">
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Show profile publicly</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.publicProfile"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                  <label class="flex items-center justify-between">
                    <span class="text-sm">Show donation history</span>
                    <input 
                      type="checkbox" 
                      v-model="settings.showDonationHistory"
                      class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    />
                  </label>
                </div>
              </div>

              <!-- Account Actions -->
              <div class="border-t pt-4 space-y-2">
                <button 
                  @click="showChangePassword = true"
                  class="w-full text-left p-3 hover:bg-gray-50 rounded-lg transition-colors text-sm"
                >
                  Change Password
                </button>
                <button 
                  @click="exportData"
                  class="w-full text-left p-3 hover:bg-gray-50 rounded-lg transition-colors text-sm"
                >
                  Export My Data
                </button>
                <button 
                  @click="showDeleteAccount = true"
                  class="w-full text-left p-3 hover:bg-red-50 rounded-lg transition-colors text-sm text-red-600"
                >
                  Delete Account
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Profile Modal -->
    <Modal 
      :open="showEditProfile" 
      title="Edit Profile" 
      @close="showEditProfile = false"
      @confirm="saveProfile"
      confirm-text="Save Changes"
    >
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
          <input 
            v-model="editForm.name" 
            type="text" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
          <input 
            v-model="editForm.phone" 
            type="tel" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Employee ID</label>
          <input 
            v-model="editForm.employeeId" 
            type="text" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
          <textarea 
            v-model="editForm.bio" 
            rows="3"
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
            placeholder="Tell us about yourself..."
          ></textarea>
        </div>
      </div>
    </Modal>

    <!-- Change Password Modal -->
    <Modal 
      :open="showChangePassword" 
      title="Change Password" 
      @close="showChangePassword = false"
      @confirm="changePassword"
      confirm-text="Update Password"
    >
      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
          <input 
            v-model="passwordForm.currentPassword" 
            type="password" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
          <input 
            v-model="passwordForm.newPassword" 
            type="password" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
          <input 
            v-model="passwordForm.confirmPassword" 
            type="password" 
            class="w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
          />
        </div>
      </div>
    </Modal>

    <!-- Avatar Upload Modal -->
    <AvatarUploadModal 
      :is-open="showAvatarUpload" 
      @close="showAvatarUpload = false"
      @uploaded="handleAvatarUploaded"
    />
  </div>
</template>

<script setup lang="ts">
import { ref, reactive, onMounted, watch, computed } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { useToastStore } from '@/stores/toast'
import { authApi, type Notification } from '@/services/api'
import Modal from '@/components/ui/Modal.vue'
import AvatarUploadModal from '@/components/ui/AvatarUploadModal.vue'
import Avatar from '@/components/ui/Avatar.vue'

const authStore = useAuthStore()
const toastStore = useToastStore()

// Profile data
const profileData = ref({
  name: '',
  email: '',
  department: '',
  role: '',
  phone: '',
  employeeId: '',
  bio: '',
  avatar: ''
})

// Statistics
const donationStats = ref({
  totalDonated: 0,
  campaignsSupported: 0,
  avgDonation: 0,
  donationsThisYear: 0
})

// Recent donations
const recentDonations = ref<Array<{
  id: string
  campaignTitle: string
  amount: number
  date: string
  status: string
}>>([])

// User campaigns
const userCampaigns = ref<Array<{
  id: string
  title: string
  category: string
  image: string
  raised: number
  goal: number
  status: string
  daysLeft: number
}>>([])

// Achievements
const achievements = ref<Array<{
  id: string
  title: string
  description: string
  icon: string
  earnedAt: string
}>>([])

// Notifications
const notifications = ref<Notification[]>([])
const notificationsLoading = ref(false)
const notificationsPage = ref(1)
const hasMoreNotifications = ref(false)
const notificationsContainer = ref<HTMLElement>()

const unreadCount = computed(() => {
  return notifications.value.filter(n => !n.read_at).length
})

// Settings
const settings = reactive({
  emailNotifications: true,
  campaignUpdates: true,
  achievementAlerts: true,
  suspensionNotifications: true,
  publicProfile: false,
  showDonationHistory: true
})

// Modal states
const showEditProfile = ref(false)
const showChangePassword = ref(false)
const showDeleteAccount = ref(false)
const showAvatarUpload = ref(false)

// Edit forms
const editForm = reactive({
  name: '',
  phone: '',
  employeeId: '',
  bio: ''
})

const passwordForm = reactive({
  currentPassword: '',
  newPassword: '',
  confirmPassword: ''
})

// Helper functions
function formatCurrency(value: number): string {
  if (value == null) return '$0'
  if (value >= 1_000_000) return `$${(value/1_000_000).toFixed(1)}M`
  if (value >= 1_000) return `$${(value/1000).toFixed(1)}K`
  return `$${value.toLocaleString()}`
}

function formatDate(dateString: string): string {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('en-US', { 
    year: 'numeric', 
    month: 'short', 
    day: 'numeric' 
  })
}

function formatTimeAgo(dateString: string): string {
  if (!dateString) return ''
  const now = new Date()
  const date = new Date(dateString)
  const diffMs = now.getTime() - date.getTime()
  const diffMins = Math.floor(diffMs / (1000 * 60))
  const diffHours = Math.floor(diffMs / (1000 * 60 * 60))
  const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24))
  
  if (diffMins < 1) return 'Just now'
  if (diffMins < 60) return `${diffMins}m ago`
  if (diffHours < 24) return `${diffHours}h ago`
  if (diffDays < 7) return `${diffDays}d ago`
  return formatDate(dateString)
}

function getNotificationStyle(type: string): string {
  switch (type) {
    case 'suspension':
      return 'bg-red-50 border-red-200 shadow-sm'
    case 'unsuspension':
      return 'bg-green-50 border-green-200 shadow-sm'
    default:
      return 'bg-blue-50 border-blue-200 shadow-sm'
  }
}

function getNotificationDotColor(type: string): string {
  switch (type) {
    case 'suspension':
      return 'bg-red-500'
    case 'unsuspension':
      return 'bg-green-500'
    default:
      return 'bg-blue-500'
  }
}

// Actions
async function saveProfile() {
  try {
    const response = await authApi.updateProfile({
      name: editForm.name,
      phone: editForm.phone,
      employee_id: editForm.employeeId,
      bio: editForm.bio
    })
    
    // Update auth store with new user data
    authStore.setUser(response.user)
    
    // Update local profile data
    Object.assign(profileData.value, {
      name: response.user.name,
      phone: response.user.phone || '',
      employeeId: response.user.employee_id || '',
      bio: response.user.bio || ''
    })
    
    toastStore.success('Profile updated successfully!')
    showEditProfile.value = false
  } catch (error: any) {
    console.error('Profile update error:', error)
    toastStore.error('Failed to update profile. Please try again.')
  }
}

function changePassword() {
  if (passwordForm.newPassword !== passwordForm.confirmPassword) {
    toastStore.error('Passwords do not match')
    return
  }
  
  // TODO: API call to change password
  toastStore.success('Password changed successfully!')
  showChangePassword.value = false
  
  // Reset form
  Object.assign(passwordForm, {
    currentPassword: '',
    newPassword: '',
    confirmPassword: ''
  })
}

function exportData() {
  // TODO: API call to export user data
  toastStore.success('Data export will be emailed to you')
}

function handleAvatarUploaded(url: string) {
  profileData.value.avatar = url
  // Update user avatar in auth store
  authStore.updateAvatar(url)
}

// Load profile data
async function loadProfileData() {
  if (!authStore.user) return
  
  // Use actual user data from auth store
  profileData.value = {
    name: authStore.user.name,
    email: authStore.user.email,
    department: authStore.user.department,
    role: authStore.user.role,
    phone: authStore.user.phone || '',
    employeeId: authStore.user.employee_id || '',
    bio: authStore.user.bio || '',
    avatar: authStore.user.avatar || ''
  }

  // Copy to edit form
  Object.assign(editForm, {
    name: profileData.value.name,
    phone: profileData.value.phone,
    employeeId: profileData.value.employeeId,
    bio: profileData.value.bio
  })

  // Load real donation data
  try {
    const donationData = await authApi.getUserDonations()
    donationStats.value = donationData.stats
    recentDonations.value = donationData.donations.map(donation => ({
      id: donation.id.toString(),
      campaignTitle: donation.campaignTitle,
      amount: donation.amount,
      date: donation.date.split('T')[0], // Convert ISO date to YYYY-MM-DD
      status: donation.status
    }))
  } catch (error) {
    console.error('Failed to load donation data:', error)
    // Keep empty arrays if API fails
    donationStats.value = {
      totalDonated: 0,
      campaignsSupported: 0,
      avgDonation: 0,
      donationsThisYear: 0
    }
    recentDonations.value = []
  }

  // Load real campaign data
  try {
    const campaignData = await authApi.getUserCampaigns()
    userCampaigns.value = campaignData.campaigns.map(campaign => ({
      id: campaign.id.toString(),
      title: campaign.title,
      category: campaign.category,
      image: campaign.image || '',
      raised: campaign.raised,
      goal: campaign.goal,
      status: campaign.status,
      contributorCount: campaign.contributorCount,
      daysLeft: campaign.status === 'active' ? 30 : 0 // TODO: Calculate actual days left from end_date
    }))
  } catch (error) {
    console.error('Failed to load campaign data:', error)
    // Keep empty array if API fails
    userCampaigns.value = []
  }

  achievements.value = [
    {
      id: '1',
      title: 'First Donation',
      description: 'Made your first donation',
      icon: '🎯',
      earnedAt: '2023-12-01'
    },
    {
      id: '2',
      title: 'Regular Donor',
      description: 'Made 5+ donations',
      icon: '⭐',
      earnedAt: '2024-01-10'
    },
    {
      id: '3',
      title: 'Campaign Creator',
      description: 'Created your first campaign',
      icon: '🚀',
      earnedAt: '2024-01-20'
    }
  ]
}

// Watch for changes in auth store user
watch(() => authStore.user, (newUser, oldUser) => {
  if (newUser) {
    profileData.value.name = newUser.name
    profileData.value.email = newUser.email
    profileData.value.department = newUser.department
    profileData.value.role = newUser.role
    profileData.value.avatar = newUser.avatar || ''
    
    // If notification count changed, refresh notifications (but don't show toast on initial load)
    if (oldUser && newUser.unread_notifications_count !== oldUser.unread_notifications_count) {
      loadNotifications(true)
    }
  }
}, { immediate: true })

// Watch for notification preferences changes and auto-save
watch([
  () => settings.emailNotifications,
  () => settings.campaignUpdates,
  () => settings.achievementAlerts,
  () => settings.suspensionNotifications
], () => {
  // Don't save on initial load, only when user actually changes settings
  if (profileData.value.name) { // Use this as a proxy for "initial load complete"
    saveNotificationPreferences()
  }
}, { deep: true })

onMounted(() => {
  loadProfileData()
  loadNotifications()
  loadNotificationPreferences()
  // Also refresh user data to get latest notification count
  authStore.refreshUser()
})

// Notification methods
const loadNotifications = async (showToast = false) => {
  try {
    notificationsLoading.value = true
    const response = await authApi.getNotifications()
    
    // Check if there are new unread notifications
    const newUnreadCount = response.data.filter(n => !n.read_at).length
    const previousUnreadCount = notifications.value.filter(n => !n.read_at).length
    
    notifications.value = response.data
    hasMoreNotifications.value = response.current_page < response.last_page
    
    // Show toast if there are new notifications and this isn't the initial load
    if (showToast && newUnreadCount > previousUnreadCount) {
      const newNotifications = newUnreadCount - previousUnreadCount
      toastStore.info(`You have ${newNotifications} new notification${newNotifications > 1 ? 's' : ''}`)
    }
  } catch (error) {
    console.error('Failed to load notifications:', error)
  } finally {
    notificationsLoading.value = false
  }
}

const loadMoreNotifications = async () => {
  if (notificationsLoading.value || !hasMoreNotifications.value) return
  
  try {
    notificationsLoading.value = true
    notificationsPage.value++
    // Note: Would need to add pagination support to the API
    // For now, just show a message
    toastStore.info('Pagination not yet implemented')
  } catch (error) {
    console.error('Failed to load more notifications:', error)
  } finally {
    notificationsLoading.value = false
  }
}

const markAsRead = async (notification: Notification) => {
  if (notification.read_at) return // Already read
  
  try {
    await authApi.markNotificationAsRead(notification.id)
    
    // Update local state
    notification.read_at = new Date().toISOString()
    
    // Update auth store unread count
    if (authStore.user) {
      authStore.user.unread_notifications_count = Math.max(0, (authStore.user.unread_notifications_count || 0) - 1)
    }
    
    toastStore.success('Notification marked as read')
  } catch (error) {
    console.error('Failed to mark notification as read:', error)
    toastStore.error('Failed to mark notification as read')
  }
}

// Notification preferences methods
const loadNotificationPreferences = async () => {
  try {
    const response = await authApi.getNotificationPreferences()
    const prefs = response.preferences
    
    // Update settings with loaded preferences
    settings.emailNotifications = prefs.email_notifications
    settings.campaignUpdates = prefs.campaign_updates
    settings.achievementAlerts = prefs.achievement_alerts
    settings.suspensionNotifications = prefs.suspension_notifications
  } catch (error) {
    console.error('Failed to load notification preferences:', error)
  }
}

const saveNotificationPreferences = async () => {
  try {
    await authApi.updateNotificationPreferences({
      email_notifications: settings.emailNotifications,
      campaign_updates: settings.campaignUpdates,
      achievement_alerts: settings.achievementAlerts,
      suspension_notifications: settings.suspensionNotifications
    })
    
    toastStore.success('Notification preferences saved successfully')
  } catch (error) {
    console.error('Failed to save notification preferences:', error)
    toastStore.error('Failed to save notification preferences')
  }
}
</script>

<style scoped>
/* Custom scrollbar for better appearance */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Fade effect for scrollable content */
.notifications-fade::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 20px;
  background: linear-gradient(transparent, rgba(255, 255, 255, 0.8));
  pointer-events: none;
}
</style>