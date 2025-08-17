
<template>
  <section class="space-y-6">
    <!-- Header with Back Button (when in donation mode) -->
    <div class="flex items-center gap-4">
      <button
        v-if="selectedCampaign"
        @click="goBackToCampaignList"
        class="flex items-center gap-2 px-3 py-2 text-sm text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-md transition-colors"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Campaign List
      </button>
      <h1 class="text-2xl font-bold">
        {{ selectedCampaign ? 'Donation Processing' : 'Choose a Campaign to Support' }}
      </h1>
    </div>

    <!-- Campaign List View (Default) -->
    <CampaignListTable
      v-if="showCampaignList"
      :campaigns="campaigns"
      :loading="loading"
      @select-campaign="selectCampaign"
    />

    <!-- Donation Form View (When campaign selected) -->
    <div v-if="showDonationForm" class="space-y-6">
      <!-- Campaign Header with Progress Bar and Confirm Button -->
      <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 relative sticky top-16 z-10 shadow-sm">
        <div class="flex items-start gap-4">
          <img :src="selectedCampaign.image || 'https://images.unsplash.com/photo-1497486751825-1233686d5d80?w=200&h=200&fit=crop'" 
               class="w-32 h-32 object-cover rounded-lg" />
          <div class="flex-1">
            <h2 class="text-xl font-bold text-gray-900">{{ selectedCampaign.title }}</h2>
            <p class="text-gray-600 mt-1">{{ selectedCampaign.summary }}</p>
            
            <!-- Progress Bar -->
            <div class="mt-4">
              <div class="flex justify-between text-sm text-gray-600 mb-2">
                <span>Progress</span>
                <span>{{ Math.round((selectedCampaign.raised / selectedCampaign.goal) * 100) }}%</span>
              </div>
              <div class="h-3 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-green-600 rounded-full transition-all duration-300" 
                     :style="{ width: `${Math.min(100, (selectedCampaign.raised / selectedCampaign.goal) * 100)}%` }"></div>
              </div>
              <div class="flex justify-between text-sm text-gray-600 mt-2">
                <span>Raised {{ formatCurrency(selectedCampaign.raised) }} of {{ formatCurrency(selectedCampaign.goal) }}</span>
                <span v-if="selectedCampaign.match > 0">Match {{ selectedCampaign.match }}%</span>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Confirm Button -->
        <button
          @click="validateAndShowReview"
          :disabled="!isFormValid"
          :class="[
            'absolute top-6 right-6 px-6 py-3 rounded-lg font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2',
            isFormValid
              ? 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500'
              : 'bg-gray-300 text-gray-500 cursor-not-allowed'
          ]"
        >
          Donation
        </button>
      </div>

      <!-- Two Column Layout -->
      <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
        <!-- Left Section: Campaign Members/Contributors -->
        <div class="bg-white border rounded-lg p-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Campaign Contributors</h3>
          <div class="space-y-4">
            <!-- Campaign Stats -->
            <div class="space-y-3">
              <h4 class="font-medium text-gray-700">Campaign Statistics</h4>
              <div class="grid grid-cols-2 gap-4">
                <div class="text-center p-3 bg-blue-50 rounded-lg">
                  <div class="text-2xl font-bold text-blue-600">{{ campaignDonations.length }}</div>
                  <div class="text-sm text-gray-600">Total Donors</div>
                </div>
                <div class="text-center p-3 bg-green-50 rounded-lg">
                  <div class="text-2xl font-bold text-green-600">{{ selectedCampaign?.daysLeft ? Math.floor(selectedCampaign.daysLeft) : 'No limit' }}</div>
                  <div class="text-sm text-gray-600">Days Left</div>
                </div>
              </div>
            </div>
            
            <!-- Recent Donations -->
            <div class="space-y-3 border-t pt-4">
              <h4 class="font-medium text-gray-700">Recent Donations</h4>
              
              <!-- Loading State -->
              <div v-if="contributorsLoading" class="flex items-center justify-center py-4">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span class="ml-2 text-sm text-gray-600">Loading donations...</span>
              </div>
              
              <!-- Empty State -->
              <div v-else-if="campaignDonations.length === 0" class="text-center py-4">
                <div class="text-gray-500">
                  <p class="text-sm">No donations yet</p>
                  <p class="text-xs">Be the first to support this campaign!</p>
                </div>
              </div>
              
              <!-- Donations List -->
              <div v-else class="space-y-2">
                <div v-for="donation in campaignDonations.slice(0, 5)" :key="donation.id" class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                  <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-sm font-medium text-blue-600">{{ getInitials(getDisplayName(donation)) }}</span>
                  </div>
                  <div class="flex-1">
                    <div class="text-sm font-medium text-gray-900">
                      {{ getDisplayName(donation) }}
                    </div>
                    <div class="text-xs text-gray-500">{{ formatTimeAgo(donation.created_at) }}</div>
                  </div>
                  <div class="text-sm font-medium text-green-600">
                    {{ getCurrencySymbol(donation.currency) }}{{ donation.amount.toLocaleString() }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Section: Donation Form -->
        <div class="space-y-6">
          <!-- Amount Selection -->
          <div class="bg-white border rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Select Amount</h3>
            <div class="flex items-center gap-3">
              <div class="flex-1 relative">
                <input 
                  type="number" 
                  v-model.number="amount" 
                  class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                  min="1" 
                  placeholder="Enter amount"
                />
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                  <span class="text-gray-500 text-sm">{{ getCurrencySymbol(selectedCurrency) }}</span>
                </div>
              </div>
              <select 
                v-model="selectedCurrency" 
                class="border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white"
              >
                <option value="USD">USD ($)</option>
                <option value="EUR">EUR (€)</option>
                <option value="GBP">GBP (£)</option>
              </select>
            </div>
          </div>

          <!-- Donation Options -->
          <div class="bg-white border rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Donation Options</h3>
            <div class="space-y-4">
              <!-- Monthly Recurring -->
              <label class="flex items-center gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="options.recurring" 
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
                <div>
                  <div class="font-medium text-gray-900">Make this a monthly donation</div>
                  <div class="text-sm text-gray-500">Support this campaign on an ongoing basis</div>
                </div>
              </label>

              <!-- Anonymous Donation -->
              <label class="flex items-center gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="options.anonymous" 
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                />
                <div>
                  <div class="font-medium text-gray-900">Donate anonymously</div>
                  <div class="text-sm text-gray-500">Your name won't appear in the donor list</div>
                </div>
              </label>

              <!-- Nickname for Anonymous -->
              <div v-if="options.anonymous" class="ml-7">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Display Name (Optional)
                </label>
                <input 
                  type="text" 
                  v-model="options.nickname" 
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                  placeholder="Enter a nickname to display"
                />
              </div>

              <!-- Message -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                  Message (Optional)
                </label>
                <textarea 
                  v-model="options.message" 
                  rows="3" 
                  class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                  placeholder="Share a message with your donation..."
                ></textarea>
              </div>
            </div>
          </div>

          <!-- Payment Method -->
          <div class="bg-white border rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Method</h3>
            <div class="space-y-4">
              <!-- Payment Method Selection -->
              <div class="space-y-3">
                <label class="flex items-center gap-3 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="payment.method" 
                    value="card" 
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="flex items-center gap-2">
                    <svg class="w-6 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                    </svg>
                    <span class="font-medium">Credit/Debit Card</span>
                  </div>
                </label>
                
                <label class="flex items-center gap-3 cursor-pointer">
                  <input 
                    type="radio" 
                    v-model="payment.method" 
                    value="paypal" 
                    class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                  />
                  <div class="flex items-center gap-2">
                    <svg class="w-6 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M20.067 8.478c.492.315.844.825.844 1.406 0 .58-.352 1.09-.844 1.406l-3.547 2.266c-.492.315-1.133.315-1.625 0l-3.547-2.266c-.492-.315-.844-.825-.844-1.406 0-.58.352-1.09.844-1.406l3.547-2.266c.492-.315 1.133-.315 1.625 0l3.547 2.266z"/>
                    </svg>
                    <span class="font-medium">PayPal</span>
                  </div>
                </label>
              </div>

              <!-- Card Payment Form -->
              <div v-if="payment.method === 'card'" class="border-t pt-4 space-y-4">
                <h4 class="font-medium text-gray-900">Card Details</h4>
                
                <!-- Card Holder Name -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Card Holder Name
                  </label>
                  <input 
                    type="text" 
                    v-model="payment.cardHolderName" 
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                    placeholder="Name on card"
                    required
      />
    </div>

                <!-- Card Number -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-2">
                    Card Number
                  </label>
                  <div class="relative">
                    <input 
                      type="text" 
                      v-model="payment.cardNumber" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                      placeholder="1234 5678 9012 3456"
                      maxlength="19"
                      required
                    />
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                      <svg class="w-6 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.11 0-1.99.89-1.99 2L2 18c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V6c0-1.11-.89-2-2-2zm0 14H4v-6h16v6zm0-10H4V6h16v2z"/>
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Expiry and CVV -->
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      Expiry Date
                    </label>
                    <input 
                      type="text" 
                      v-model="payment.expiryDate" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                      placeholder="MM/YY"
                      maxlength="5"
                      required
                    />
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                      CVV
                    </label>
                    <input 
                      type="text" 
                      v-model="payment.cvv" 
                      class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" 
                      placeholder="123"
                      maxlength="4"
                      required
                    />
                  </div>
                </div>
              </div>

              <!-- PayPal Form -->
              <div v-if="payment.method === 'paypal'" class="border-t pt-4 space-y-4">
                <h4 class="font-medium text-gray-900">PayPal Account</h4>
                
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                  <div class="flex items-center gap-3">
                    <svg class="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M20.067 8.478c.492.315.844.825.844 1.406 0 .58-.352 1.09-.844 1.406l-3.547 2.266c-.492.315-1.133.315-1.625 0l-3.547-2.266c-.492-.315-.844-.825-.844-1.406 0-.58.352-1.09.844-1.406l3.547-2.266c.492-.315 1.133-.315 1.625 0l3.547 2.266z"/>
                    </svg>
                    <div>
                      <div class="font-medium text-blue-900">PayPal Checkout</div>
                      <div class="text-sm text-blue-700">You'll be redirected to PayPal to complete your payment securely</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Review Dialog -->
      <div v-if="showReviewDialog" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Review Your Donation</h3>
          
          <div class="space-y-4 mb-6">
            <div class="flex justify-between">
              <span class="text-gray-600">Campaign:</span>
              <span class="font-medium">{{ selectedCampaign.title }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Amount:</span>
              <span class="font-medium">{{ getCurrencySymbol(selectedCurrency) }}{{ amount.toLocaleString() }}</span>
            </div>
            <div v-if="options.recurring" class="flex justify-between">
              <span class="text-gray-600">Frequency:</span>
              <span class="font-medium text-blue-600">Monthly</span>
            </div>
            <div v-if="options.anonymous" class="flex justify-between">
              <span class="text-gray-600">Display Name:</span>
              <span class="font-medium">{{ options.nickname || 'Anonymous' }}</span>
            </div>
            <div v-if="options.message" class="border-t pt-4">
              <div class="text-gray-600 mb-2">Message:</div>
              <div class="text-sm bg-gray-50 p-3 rounded">{{ options.message }}</div>
            </div>
          </div>
          
          <div class="flex gap-3">
            <button
              @click="showReviewDialog = false"
              class="flex-1 px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
            >
              Cancel
            </button>
            <button
              @click="confirmDonation"
              :disabled="donationLoading"
              :class="[
                'flex-1 px-4 py-2 rounded-lg transition-colors',
                donationLoading
                  ? 'bg-gray-400 text-gray-200 cursor-not-allowed'
                  : 'bg-blue-600 text-white hover:bg-blue-700'
              ]"
            >
              <span v-if="donationLoading">Processing...</span>
              <span v-else>Confirm Donation</span>
            </button>
          </div>
        </div>
      </div>

      <SuccessConfirmation v-if="success" :campaign="selectedCampaign" :amount="amount" :options="options" />
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useToastStore } from '@/stores/toast'
import { campaignApi } from '@/services/api'
import { useSuspensionGuard } from '@/composables/useSuspensionGuard'
import CampaignListTable from './DonationProcessingInterface/components/CampaignListTable.vue'
import SuccessConfirmation from './DonationProcessingInterface/components/SuccessConfirmation.vue'

const route = useRoute()
const router = useRouter()
const toastStore = useToastStore()
const { checkSuspensionBeforeAction } = useSuspensionGuard()

// Campaign list state
const campaigns = ref<any[]>([])
const loading = ref(false)

// Campaign contributors state
const campaignDonations = ref<any[]>([])
const contributorsLoading = ref(false)

// Selected campaign and donation form state
const selectedCampaign = ref<any>(null)
const amount = ref(50)
const selectedCurrency = ref('USD')
const options = ref({ recurring: false, anonymous: false, message: '', nickname: '' })
const payment = ref({ 
  method: 'card', 
  last4: '4242', 
  brand: 'Visa',
  cardHolderName: '',
  cardNumber: '',
  expiryDate: '',
  cvv: ''
})
const success = ref(false)
const showReviewDialog = ref(false)
const donationLoading = ref(false)

// Check if we have a campaign ID in the URL
const campaignId = computed(() => route.params.id as string)

// Computed properties for template rendering
const showCampaignList = computed(() => !selectedCampaign.value)
const showDonationForm = computed(() => !!selectedCampaign.value)

// Form validation
const isFormValid = computed(() => {
  // Check if amount is valid
  if (!amount.value || amount.value <= 0) return false
  
  // Check payment method validation
  if (payment.value.method === 'card') {
    return !!(payment.value.cardHolderName && 
              payment.value.cardNumber && 
              payment.value.expiryDate && 
              payment.value.cvv)
  }
  
  // PayPal is always valid (no form fields to validate)
  return true
})

// Fetch campaigns available for donation
async function fetchCampaigns() {
  loading.value = true
  try {
    const response = await campaignApi.discover({ per_page: 9999 })
    console.log('Donation page - Total campaigns from API:', response.data.length)
    console.log('Donation page - API meta:', response.meta)
    
    campaigns.value = response.data.map((campaign: any) => ({
      id: campaign.id,
      title: campaign.title,
      summary: campaign.summary,
      description: campaign.description,
      category: campaign.category,
      department: campaign.department,
      image: campaign.image,
      raised: campaign.raised,
      goal: campaign.goal,
      match: campaign.match || 0,
      daysLeft: campaign.daysLeft,
      status: campaign.status,
      createdAt: campaign.createdAt,
      deadline: campaign.deadline,
      ownerId: campaign.ownerId,
      ownerName: campaign.ownerName,
      // Map to expected donation form format
      goalAmount: campaign.goal,
      currentAmount: campaign.raised,
      matchPercentage: campaign.match || 0
    }))
    
    console.log('Donation page - Final campaigns count:', campaigns.value.length)
  } catch (error: any) {
    console.error('Failed to fetch campaigns:', error)
    toastStore.error('Failed to load campaigns for donation')
  } finally {
    loading.value = false
  }
}

function selectCampaign(campaign: any) {
  selectedCampaign.value = campaign
  // Reset form state when selecting a new campaign
  amount.value = 50
  selectedCurrency.value = 'USD'
  options.value = { recurring: false, anonymous: false, message: '', nickname: '' }
  payment.value = { 
    method: 'card', 
    last4: '4242', 
    brand: 'Visa',
    cardHolderName: '',
    cardNumber: '',
    expiryDate: '',
    cvv: ''
  }
  success.value = false
  showReviewDialog.value = false
  donationLoading.value = false
}

function goBackToCampaignList() {
  selectedCampaign.value = null
  success.value = false
  showReviewDialog.value = false
  donationLoading.value = false
  // Reset payment form
  payment.value = { 
    method: 'card', 
    last4: '4242', 
    brand: 'Visa',
    cardHolderName: '',
    cardNumber: '',
    expiryDate: '',
    cvv: ''
  }
  // Navigate to campaign list URL
  router.push('/donation-processing-interface')
}

async function fetchCampaignById(id: string) {
  try {
    const response = await campaignApi.getById(parseInt(id))
    const campaign = response.data
    
    // Map to expected donation form format
    selectedCampaign.value = {
      id: campaign.id,
      title: campaign.title,
      summary: campaign.summary,
      description: campaign.description,
      category: campaign.category,
      department: campaign.department,
      image: campaign.image,
      raised: campaign.raised,
      goal: campaign.goal,
      match: campaign.match || 0,
      daysLeft: campaign.daysLeft,
      status: campaign.status,
      createdAt: campaign.createdAt,
      deadline: campaign.deadline,
      ownerId: campaign.ownerId,
      ownerName: campaign.ownerName,
      // Map to expected donation form format
      goalAmount: campaign.goal,
      currentAmount: campaign.raised,
      matchPercentage: campaign.match || 0
    }
    
    // Fetch campaign donations
    await fetchCampaignDonations(parseInt(id))
  } catch (error: any) {
    console.error('Failed to fetch campaign:', error)
    toastStore.error('Campaign not found')
    // Redirect to campaign list if campaign not found
    router.push('/donation-processing-interface')
  }
}

async function fetchCampaignDonations(campaignId: number) {
  try {
    contributorsLoading.value = true
    const response = await campaignApi.getCampaignDonations(campaignId)
    campaignDonations.value = response.data
  } catch (error: any) {
    console.error('Failed to fetch campaign donations:', error)
    campaignDonations.value = []
  } finally {
    contributorsLoading.value = false
  }
}

function formatCurrency(amount: number): string {
  if (amount == null) return '$0'
  if (amount >= 1_000_000) return `$${(amount / 1_000_000).toFixed(1)}M`
  if (amount >= 1_000) return `$${(amount / 1_000).toFixed(1)}K`
  return `$${amount.toLocaleString()}`
}

function getCurrencySymbol(currency: string): string {
  switch (currency) {
    case 'USD': return '$'
    case 'EUR': return '€'
    case 'GBP': return '£'
    default: return '$'
  }
}

function formatTimeAgo(dateString: string): string {
  const date = new Date(dateString)
  const now = new Date()
  const diffInSeconds = Math.floor((now.getTime() - date.getTime()) / 1000)
  
  if (diffInSeconds < 60) return 'Just now'
  if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)} minutes ago`
  if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)} hours ago`
  if (diffInSeconds < 2592000) return `${Math.floor(diffInSeconds / 86400)} days ago`
  return `${Math.floor(diffInSeconds / 2592000)} months ago`
}

function getDisplayName(donation: any): string {
  if (donation.is_anonymous) {
    // Check if there's a nickname in the meta field
    if (donation.meta && donation.meta.nickname) {
      return donation.meta.nickname
    }
    return 'Anonymous'
  }
  return donation.user?.name || 'Unknown'
}

function getInitials(name: string): string {
  if (name === 'Anonymous' || name === 'Unknown') {
    return 'A'
  }
  return name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)
}



function validateAndShowReview() {
  if (!isFormValid.value) {
    toastStore.error('Please fill in all required fields and ensure amount is greater than 0')
    return
  }
  showReviewDialog.value = true
}

async function confirmDonation() {
  if (!checkSuspensionBeforeAction('process this donation')) return
  
  try {
    donationLoading.value = true
    showReviewDialog.value = false
    
    // Prepare donation data
    const donationData = {
      amount: amount.value,
      currency: selectedCurrency.value,
      method: payment.value.method,
      recurring: options.value.recurring,
      anonymous: options.value.anonymous,
      message: options.value.message || undefined,
      nickname: options.value.nickname || undefined
    }

    // Create donation
    const response = await campaignApi.createDonation(selectedCampaign.value.id, donationData)
    
    if (response.status === 'succeeded') {
      success.value = true
      toastStore.success('Thank you for your donation!')
      
      // Refresh campaign data to update progress bar
      await fetchCampaignById(campaignId.value)
      
      // Refresh donations list to show new donation
      await fetchCampaignDonations(selectedCampaign.value.id)
    } else {
      toastStore.error('Donation failed. Please try again.')
    }
  } catch (error: any) {
    console.error('Donation error:', error)
    toastStore.error('Donation failed. Please try again.')
  } finally {
    donationLoading.value = false
  }
}

function confirm() { 
  success.value = true 
}

// Function to handle initial load and route changes
async function handleRouteChange() {
  if (campaignId.value) {
    // If we have a campaign ID in URL, fetch that specific campaign
    await fetchCampaignById(campaignId.value)
  } else {
    // Otherwise, fetch all campaigns for the list view
    await fetchCampaigns()
  }
}

onMounted(async () => {
  await handleRouteChange()
})

// Watch for route changes (when URL parameters change)
watch(() => route.params.id, async (newId, oldId) => {
  if (newId !== oldId) {
    // Reset component state when route changes
    selectedCampaign.value = null
    success.value = false
    showReviewDialog.value = false
    donationLoading.value = false
    
    await handleRouteChange()
  }
}, { immediate: false })

// Also watch for route path changes (for browser back/forward navigation)
watch(() => route.path, async (newPath, oldPath) => {
  if (newPath !== oldPath) {
    // Reset component state when navigating between different routes
    selectedCampaign.value = null
    success.value = false
    showReviewDialog.value = false
    donationLoading.value = false
    
    await handleRouteChange()
  }
}, { immediate: false })
</script>
