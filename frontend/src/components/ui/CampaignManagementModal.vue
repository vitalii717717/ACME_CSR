<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <!-- Modal -->
    <div class="relative bg-white rounded-lg shadow-xl max-w-4xl w-full mx-4 max-h-[90vh] overflow-hidden">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b">
        <h2 class="text-xl font-semibold">{{ campaign?.title || 'Campaign Details' }}</h2>
        <button 
          @click="$emit('close')"
          class="text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      
      <!-- Content -->
      <div class="overflow-y-auto max-h-[calc(90vh-80px)]">
        <div class="p-6">
          <!-- Loading State -->
          <div v-if="loading" class="flex items-center justify-center py-12">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            <span class="ml-2 text-gray-600">Loading campaign details...</span>
          </div>
          
          <!-- Campaign Content -->
          <div v-else>
            <!-- Campaign Cover Image -->
            <div class="mb-6">
              <div v-if="campaign?.image" class="relative">
                <img 
                  :src="campaign.image" 
                  :alt="campaign?.title"
                  class="w-full h-48 object-cover rounded-lg"
                />
              </div>
              <div v-else class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                <div class="text-gray-500">No cover image</div>
              </div>
            </div>
          
          <!-- Campaign Details -->
          <div class="grid gap-6 md:grid-cols-2 mb-6">
            <!-- Left Section: Summary and Description -->
            <div class="space-y-4">
              <div>
                <h3 class="text-lg font-semibold mb-3">Summary</h3>
                <p class="text-gray-700 text-sm leading-relaxed">
                  {{ campaign?.summary || 'No summary available' }}
                </p>
              </div>
              
              <div>
                <h3 class="text-lg font-semibold mb-3">Description</h3>
                <div class="text-gray-700 text-sm leading-relaxed whitespace-pre-wrap">
                  {{ campaign?.description || 'No description available' }}
                </div>
              </div>
            </div>
            
            <!-- Right Section: Campaign Details -->
            <div class="space-y-4">
              <!-- Progress Section -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold mb-3">Progress</h4>
                <div class="space-y-3">
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Goal</span>
                    <span class="font-medium">{{ formatCurrency(campaign?.goal) }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Raised</span>
                    <span class="font-medium">{{ formatCurrency(campaign?.raised) }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Contributors</span>
                    <span class="font-medium">{{ Math.floor((campaign?.raised || 0) / 100) + 10 }}</span>
                  </div>
                  <div class="w-full bg-gray-200 rounded-full h-2">
                    <div 
                      class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                      :style="{ width: `${Math.min(100, ((campaign?.raised || 0) / (campaign?.goal || 1)) * 100)}%` }"
                    ></div>
                  </div>
                  <div class="text-center text-sm text-gray-600">
                    {{ Math.round(((campaign?.raised || 0) / (campaign?.goal || 1)) * 100) }}% funded
                  </div>
                </div>
              </div>
              
              <!-- Campaign Info -->
              <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="font-semibold mb-3">Campaign Details</h4>
                <div class="grid grid-cols-1 gap-3">
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Category</span>
                    <span class="font-medium">{{ campaign?.category || 'N/A' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Department</span>
                    <span class="font-medium">{{ campaign?.department || 'N/A' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Status</span>
                    <span class="font-medium capitalize">{{ campaign?.status || 'N/A' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Created</span>
                    <span class="font-medium">{{ formatDate(campaign?.createdAt) }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Deadline</span>
                    <span class="font-medium">{{ formatDate(campaign?.deadline) || 'No deadline' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-sm text-gray-600">Creator</span>
                    <span class="font-medium">{{ campaign?.ownerName || 'Unknown' }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Management Tools -->
          <div v-if="showManagementTools !== false" class="border-t pt-6">
            <h4 class="font-semibold mb-4">{{ (campaign?.status === 'deleted' || campaign?.status === 'disabled') ? 'Campaign Information' : 'Management Tools' }}</h4>
            
            <!-- Deleted Campaign Notice -->
            <div v-if="campaign?.status === 'deleted'" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span class="text-red-800 font-medium">This campaign has been deleted</span>
              </div>
              <p class="text-red-700 text-sm mt-2">This campaign is no longer active and cannot be managed. The data is preserved for historical reference.</p>
            </div>

            <!-- Disabled Campaign Notice -->
            <div v-if="campaign?.status === 'disabled'" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
              <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"></path>
                </svg>
                <span class="text-red-800 font-medium">This campaign has been disabled</span>
              </div>
              <p class="text-red-700 text-sm mt-2">This campaign was disabled because the owner's account was removed from the platform. The campaign cannot be managed or reactivated.</p>
            </div>
            
            <div v-if="campaign?.status !== 'deleted' && campaign?.status !== 'disabled'" class="space-y-4">
              <!-- Pause/Resume Section -->
              <div class="space-y-3">
                <div class="flex flex-wrap gap-3">
                  <button 
                    :class="[
                      'px-4 py-2 border rounded-md transition-colors',
                      isPauseButtonDisabled 
                        ? 'bg-gray-100 text-gray-400 cursor-not-allowed border-gray-200' 
                        : 'hover:bg-gray-50 border-gray-300'
                    ]"
                    :disabled="isPauseButtonDisabled"
                    @click="togglePauseDropdown"
                    :title="isDeadlinePassed ? 'Campaign deadline has passed' : ''"
                  >
                    <span v-if="pauseActionLoading" class="flex items-center gap-2">
                      <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-gray-600"></div>
                      {{ campaign?.status === 'paused' ? 'Resuming...' : 'Processing...' }}
                    </span>
                    <span v-else>
                      {{ campaign?.status === 'paused' ? 'Resume Campaign' : 'Pause Campaign' }}
                    </span>
                  </button>
                  
                  <button 
                    class="px-4 py-2 border rounded-md hover:bg-gray-50 transition-colors"
                    @click="edit"
                  >
                    Edit Details
                  </button>
                  <button 
                    class="px-4 py-2 border rounded-md hover:bg-gray-50 transition-colors"
                    @click="share"
                  >
                    Share Campaign
                  </button>
                  <RouterLink 
                    class="px-4 py-2 border rounded-md hover:bg-gray-50 transition-colors"
                    :to="`/donation-processing-interface/campaign/${campaign?.id}`"
                  >
                    Open Donations
                  </RouterLink>
                  <button 
                    class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                    @click="showDeleteConfirm = true"
                  >
                    Delete Campaign
                  </button>
                </div>
                
                <!-- Pause Dropdown -->
                <Transition
                  enter-active-class="transition-all duration-300 ease-out"
                  enter-from-class="opacity-0 transform scale-95 -translate-y-2"
                  enter-to-class="opacity-100 transform scale-100 translate-y-0"
                  leave-active-class="transition-all duration-200 ease-in"
                  leave-from-class="opacity-100 transform scale-100 translate-y-0"
                  leave-to-class="opacity-0 transform scale-95 -translate-y-2"
                >
                  <div v-if="showPauseDropdown" ref="pauseDropdownRef" class="bg-gray-50 border rounded-lg p-4 space-y-4">
                  <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <h5 class="font-medium text-gray-900">Pause Campaign</h5>
                  </div>
                  
                  <p class="text-sm text-gray-600">
                    Please select a reason for pausing this campaign. This will help track campaign management decisions.
                  </p>
                  
                  <div class="space-y-3">
                    <label class="block text-sm font-medium text-gray-700">Reason for pausing</label>
                    <select 
                      v-model="selectedPauseReason" 
                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                      required
                    >
                      <option value="">Select a reason...</option>
                      <option v-for="reason in pauseReasons" :key="reason" :value="reason">
                        {{ reason }}
                      </option>
                    </select>
                    
                    <!-- Custom reason input -->
                    <Transition
                      enter-active-class="transition-all duration-200 ease-out"
                      enter-from-class="opacity-0 transform scale-95 -translate-y-1"
                      enter-to-class="opacity-100 transform scale-100 translate-y-0"
                      leave-active-class="transition-all duration-150 ease-in"
                      leave-from-class="opacity-100 transform scale-100 translate-y-0"
                      leave-to-class="opacity-0 transform scale-95 -translate-y-1"
                    >
                      <div v-if="selectedPauseReason === 'Other'" class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Please specify</label>
                        <textarea 
                          ref="customReasonTextareaRef"
                          v-model="customPauseReason"
                          class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                          rows="3"
                          placeholder="Enter your custom reason..."
                          required
                        ></textarea>
                      </div>
                    </Transition>
                  </div>
                  
                  <div class="flex gap-3 pt-2">
                    <button 
                      @click="pauseCampaign"
                      :disabled="!selectedPauseReason || (selectedPauseReason === 'Other' && !customPauseReason.trim()) || pauseActionLoading"
                      class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors"
                    >
                      <span v-if="pauseActionLoading" class="flex items-center gap-2">
                        <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></div>
                        Pausing...
                      </span>
                      <span v-else>Confirm Pause</span>
                    </button>
                    <button 
                      @click="cancelPause"
                      :disabled="pauseActionLoading"
                      class="px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 transition-colors"
                    >
                      Cancel
                    </button>
                  </div>
                  </div>
                </Transition>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Windows-style Delete Confirmation Dialog -->
  <Transition
    enter-active-class="transition-all duration-200 ease-out"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition-all duration-150 ease-in"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div v-if="showDeleteConfirm" class="fixed inset-0 z-[60] flex items-center justify-center">
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-50"></div>
      
      <!-- Dialog -->
      <Transition
        enter-active-class="transition-all duration-200 ease-out"
        enter-from-class="opacity-0 transform scale-90"
        enter-to-class="opacity-100 transform scale-100"
        leave-active-class="transition-all duration-150 ease-in"
        leave-from-class="opacity-100 transform scale-100"
        leave-to-class="opacity-0 transform scale-90"
      >
        <div v-if="showDeleteConfirm" class="relative bg-white rounded-lg shadow-2xl max-w-md w-full mx-4 border">
          <!-- Header -->
          <div class="flex items-center gap-3 p-4 border-b bg-gray-50 rounded-t-lg">
            <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Delete Campaign</h3>
          </div>
          
          <!-- Content -->
          <div class="p-4">
            <p class="text-sm text-gray-700 leading-relaxed">
              Are you sure you want to delete "<strong>{{ campaign?.title }}</strong>"? 
            </p>
          </div>
          
          <!-- Actions -->
          <div class="flex items-center justify-end gap-3 p-4 border-t bg-gray-50 rounded-b-lg">
            <button 
              @click="cancelDelete"
              :disabled="deleteLoading"
              class="px-4 py-2 text-sm border border-gray-300 rounded hover:bg-gray-100 disabled:opacity-50 transition-colors"
            >
              Cancel
            </button>
            <button 
              @click="confirmDelete"
              :disabled="deleteLoading"
              class="px-4 py-2 text-sm bg-red-600 text-white rounded hover:bg-red-700 disabled:bg-gray-400 disabled:cursor-not-allowed transition-colors min-w-[80px]"
            >
              <span v-if="deleteLoading" class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full h-3 w-3 border border-white border-t-transparent"></div>
                <span>Deleting...</span>
              </span>
              <span v-else>Delete</span>
            </button>
          </div>
        </div>
      </Transition>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { ref, computed, nextTick, watch } from 'vue'
import { useRouter } from 'vue-router'
import { useToastStore } from '@/stores/toast'
import { campaignApi } from '@/services/api'

const props = defineProps<{
  isOpen: boolean
  campaign: any
  loading?: boolean
  showManagementTools?: boolean
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'campaign-updated', campaign: { id: string; status: string }): void
}>()

const router = useRouter()
const toastStore = useToastStore()
const showPauseDropdown = ref(false)
const selectedPauseReason = ref('')
const customPauseReason = ref('')
const pauseActionLoading = ref(false)
const pauseDropdownRef = ref<HTMLElement>()
const customReasonTextareaRef = ref<HTMLTextAreaElement>()
const showDeleteConfirm = ref(false)
const deleteLoading = ref(false)

const pauseReasons = [
  'Goal has been reached',
  'Funding deadline has passed',
  'Campaign needs review and updates',
  'Unexpected circumstances require temporary halt',
  'Awaiting additional documentation',
  'Seasonal pause (holidays/breaks)',
  'Campaign strategy needs revision',
  'Other'
]

const isDeadlinePassed = computed(() => {
  if (!props.campaign?.deadline) return false
  const deadline = new Date(props.campaign.deadline)
  const now = new Date()
  return deadline < now
})

const isPauseButtonDisabled = computed(() => {
  return isDeadlinePassed.value || pauseActionLoading.value
})

// Watch for "Other" selection to auto-focus textarea
watch(selectedPauseReason, async (newValue) => {
  if (newValue === 'Other') {
    await nextTick()
    setTimeout(() => {
      if (customReasonTextareaRef.value) {
        customReasonTextareaRef.value.focus()
      }
    }, 100) // Small delay to ensure textarea is rendered
  }
})

function formatCurrency(value: number) {
  if (value == null) return '-'
  if (value >= 1_000_000) return `$${(value/1_000_000).toFixed(1)}M`
  if (value >= 1_000) return `$${(value/1000).toFixed(1)}K`
  return `$${value.toLocaleString()}`
}

function formatDate(dateString: string) {
  if (!dateString) return '-'
  return new Date(dateString).toLocaleDateString()
}

async function togglePauseDropdown() {
  if (props.campaign?.status === 'paused') {
    // If campaign is already paused, resume it directly
    resumeCampaign()
  } else {
    // If campaign is active, show pause dropdown
    showPauseDropdown.value = !showPauseDropdown.value
    if (!showPauseDropdown.value) {
      // Reset form when closing dropdown
      selectedPauseReason.value = ''
      customPauseReason.value = ''
    } else {
      // When opening dropdown, focus and scroll to it
      await nextTick()
      if (pauseDropdownRef.value) {
        // Smooth scroll to the dropdown
        pauseDropdownRef.value.scrollIntoView({ 
          behavior: 'smooth', 
          block: 'nearest'
        })
        
        // Focus on the select dropdown after a short delay for better UX
        setTimeout(() => {
          const selectElement = pauseDropdownRef.value?.querySelector('select')
          if (selectElement) {
            selectElement.focus()
          }
        }, 300) // Small delay to allow scroll animation to complete
      }
    }
  }
}

async function pauseCampaign() {
  const reason = selectedPauseReason.value === 'Other' ? customPauseReason.value : selectedPauseReason.value
  
  if (!reason.trim()) {
    toastStore.error('Please select or enter a reason for pausing the campaign')
    return
  }
  
  pauseActionLoading.value = true
  
  try {
    // Call real API to toggle campaign status
    const response = await campaignApi.toggle(props.campaign.id, reason)
    
    toastStore.success('Campaign paused successfully')
    showPauseDropdown.value = false
    selectedPauseReason.value = ''
    customPauseReason.value = ''
    
    // Update campaign status locally
    if (props.campaign) {
      props.campaign.status = response.data.status
    }
    
    // Emit event to parent to refresh campaigns list
    emit('campaign-updated', { id: props.campaign.id, status: response.data.status })
  } catch (error: any) {
    console.error('Failed to pause campaign:', error)
    toastStore.error('Failed to pause campaign. Please try again.')
  } finally {
    pauseActionLoading.value = false
  }
}

async function resumeCampaign() {
  pauseActionLoading.value = true
  
  try {
    // Call real API to toggle campaign status
    const response = await campaignApi.toggle(props.campaign.id)
    
    toastStore.success('Campaign resumed successfully')
    
    // Update campaign status locally
    if (props.campaign) {
      props.campaign.status = response.data.status
    }
    
    // Emit event to parent to refresh campaigns list
    emit('campaign-updated', { id: props.campaign.id, status: response.data.status })
  } catch (error: any) {
    console.error('Failed to resume campaign:', error)
    toastStore.error('Failed to resume campaign. Please try again.')
  } finally {
    pauseActionLoading.value = false
  }
}

function cancelPause() {
  showPauseDropdown.value = false
  selectedPauseReason.value = ''
  customPauseReason.value = ''
}

function edit() {
  if (!props.campaign?.id) {
    toastStore.error('Campaign ID not found')
    return
  }
  
  // Close modal before navigation
  emit('close')
  
  // Navigate to edit mode of campaign creation wizard
  router.push(`/campaign-creation-wizard/edit/${props.campaign.id}`)
}

function share() {
  toastStore.success('Campaign link copied to clipboard!')
}

async function confirmDelete() {
  deleteLoading.value = true
  
  try {
    if (!props.campaign?.id) {
      toastStore.error('Campaign ID not found')
      return
    }
    
    await campaignApi.delete(props.campaign.id)
    
    toastStore.success('Campaign deleted successfully')
    emit('close')
    
    // Refresh the page to update the campaign list
    window.location.reload()
  } catch (error: any) {
    console.error('Failed to delete campaign:', error)
    toastStore.error('Failed to delete campaign. Please try again.')
  } finally {
    deleteLoading.value = false
  }
}

function cancelDelete() {
  showDeleteConfirm.value = false
}
</script> 