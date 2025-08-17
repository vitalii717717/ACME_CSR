
<template>
  <div class="bg-white border rounded-lg overflow-hidden">
    <div class="relative">
      <!-- Taller hero image -->
      <img :src="featuredCampaign?.image" alt="" class="w-full h-80 object-cover">
      <div class="absolute inset-0 bg-black/40"></div>
      
      <!-- Campaign info overlay on bottom left -->
      <div class="absolute bottom-0 left-0 p-6 text-white max-w-md">
        <!-- Campaign title -->
        <h2 class="text-2xl font-bold mb-2">{{ featuredCampaign?.title }}</h2>
        
        <!-- Summary (2 lines max with ellipsis) -->
        <p class="text-sm opacity-90 mb-4 line-clamp-2 leading-relaxed">
          {{ featuredCampaign?.description }}
        </p>
        
        <!-- Progress section -->
        <div class="mb-4">
          <!-- Progress labels -->
          <div class="flex justify-between items-end mb-2">
            <div class="text-sm font-medium">
              {{ formatCurrency(featuredCampaign?.raised || 0) }}
            </div>
            <div class="text-sm font-medium">
              {{ progressPercentage }}%
            </div>
          </div>
          
          <!-- Progress bar -->
          <div class="w-full bg-white/20 rounded-full h-3 mb-2">
            <div 
              class="bg-white h-3 rounded-full transition-all duration-500"
              :style="{ width: progressPercentage + '%' }"
            ></div>
          </div>
          
          <!-- Stats under progress bar -->
          <div class="flex justify-between text-xs opacity-90">
            <span>{{ featuredCampaign?.totalDonors || 0 }} contributors</span>
            <span>{{ Math.floor(featuredCampaign?.daysLeft || 0) }} days remaining</span>
          </div>
        </div>
        
        <!-- Action buttons -->
        <div class="flex gap-3">
          <Button @click="donate" class="bg-blue-600 hover:bg-blue-700 text-white font-medium">
            Donate Now
          </Button>
          <Button 
            variant="outline" 
            @click="learnMore" 
            class="text-white border-white hover:bg-white hover:text-black font-medium"
          >
            Learn More
          </Button>
        </div>
      </div>
    </div>
  </div>

  <!-- Campaign Details Modal -->
  <CampaignManagementModal
    :is-open="showModal"
    :campaign="props.featuredCampaign"
    :loading="modalLoading"
    :show-management-tools="false"
    @close="closeModal"
  />
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRouter } from 'vue-router'
import Button from '@/components/ui/Button.vue'
import CampaignManagementModal from '@/components/ui/CampaignManagementModal.vue'

const props = defineProps<{ featuredCampaign: any }>()
const router = useRouter()

// Modal state
const showModal = ref(false)
const modalLoading = ref(false)

// Calculate progress percentage
const progressPercentage = computed(() => {
  if (!props.featuredCampaign?.goal || !props.featuredCampaign?.raised) return 0
  const percentage = (props.featuredCampaign.raised / props.featuredCampaign.goal) * 100
  return Math.min(100, Math.round(percentage)) // Cap at 100%
})

function donate(){ 
  router.push(`/donation-processing-interface/campaign/${props.featuredCampaign?.id}`) 
}

function learnMore(){ 
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

function formatCurrency(v:number){ 
  if (v==null) return '-'
  return `$${v.toLocaleString()}`
}
</script>
