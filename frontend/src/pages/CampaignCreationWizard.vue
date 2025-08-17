
<template>
  <section class="space-y-6">
    <h1 class="text-2xl font-bold">{{ isEditMode ? 'Edit Campaign' : 'Campaign Creation Wizard' }}</h1>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <span class="ml-2 text-gray-600">Loading campaign data...</span>
    </div>

    <div v-else class="grid gap-6 lg:grid-cols-[280px_1fr]">
      <ProgressIndicator :current-step="step" :total-steps="steps.length" :completed-steps="completed" />

      <div class="space-y-4">
        <component :is="currentComp" v-model="form" />

        <AutoSaveIndicator :status="autosaveStatus" />

        <StepNavigation
          :can-prev="step>0"
          :can-next="step<steps.length-1 && isStepValid"
          :can-submit="isStepValid && step===steps.length-1"
          :loading="submitting"
          @prev="prev"
          @next="next"
          @submit="submit"
        />
      </div>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref, computed, watch, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useToastStore } from '@/stores/toast'
import { campaignApi } from '@/services/api'
import { useSuspensionGuard } from '@/composables/useSuspensionGuard'
import ProgressIndicator from './CampaignCreationWizard/components/ProgressIndicator.vue'
import StepNavigation from './CampaignCreationWizard/components/StepNavigation.vue'
import AutoSaveIndicator from './CampaignCreationWizard/components/AutoSaveIndicator.vue'
import BasicInfoStep from './CampaignCreationWizard/components/BasicInfoStep.vue'
import GoalsTimelineStep from './CampaignCreationWizard/components/GoalsTimelineStep.vue'
import ContentMediaStep from './CampaignCreationWizard/components/ContentMediaStep.vue'
import ReviewSubmitStep from './CampaignCreationWizard/components/ReviewSubmitStep.vue'

const router = useRouter()
const route = useRoute()
const toastStore = useToastStore()
const { checkSuspensionBeforeAction } = useSuspensionGuard()
const submitting = ref(false)
const loading = ref(false)

// Check if we're in edit mode
const isEditMode = computed(() => !!route.params.id)
const campaignId = computed(() => route.params.id as string)

const steps = [
  { key:'basic', comp: BasicInfoStep },
  { key:'goals', comp: GoalsTimelineStep },
  { key:'content', comp: ContentMediaStep },
  { key:'review', comp: ReviewSubmitStep },
]
const step = ref(0)
const form = ref({
  title:'',
  category:'Education',
  department:'Engineering',
  goal: 50000,
  deadline: '',
  summary: '',
  description: '',
  image: '',
  media: [] as string[]
})

const currentComp = computed(() => steps[step.value].comp)
const completed = computed(() => steps.map((_, i) => i < step.value ? i : null).filter(v => v!==null) as number[])
const isValid = computed(() => !!form.value.title && !!form.value.goal)

const isStepValid = computed(() => {
  if (step.value === 0) {
    return !!form.value.title && (form.value.goal ?? 0) > 0 && !!form.value.deadline
  }
  if (step.value === 1) {
    return !!form.value.summary && !!form.value.description
  }
  if (step.value === 2) {
    return true
  }
  return true
})

// autosave demo
const autosaveStatus = ref<'idle'|'saving'|'saved'>('idle')
watch(form, async () => {
  autosaveStatus.value = 'saving'
  await new Promise(r => setTimeout(r, 400))
  autosaveStatus.value = 'saved'
}, { deep: true })

function next() {
  if (!checkSuspensionBeforeAction('proceed to the next step')) return
  if (step.value < steps.length-1) step.value++
}
function prev(){ if(step.value > 0) step.value-- }

async function loadCampaignData() {
  if (!isEditMode.value) return
  
  loading.value = true
  try {
    const response = await campaignApi.getById(campaignId.value)
    const campaign = response.data
    
    // Populate form with existing campaign data
    form.value = {
      title: campaign.title || '',
      category: campaign.category || 'Education',
      department: campaign.department || 'Engineering',
      goal: campaign.goal || 50000,
      deadline: campaign.deadline || '',
      summary: campaign.summary || '',
      description: campaign.description || '',
      image: campaign.image || '',
      media: campaign.media || []
    }
  } catch (error: any) {
    console.error('Failed to load campaign data:', error)
    toastStore.error('Failed to load campaign data')
    router.push('/campaign-management-dashboard')
  } finally {
    loading.value = false
  }
}

async function submit() {
  if (!checkSuspensionBeforeAction('create this campaign')) return
  
  submitting.value = true
  
  try {
    // Prepare campaign data for API
    const campaignData = {
      title: form.value.title,
      summary: form.value.summary,
      description: form.value.description,
      category: form.value.category,
      department: form.value.department,
      goal: form.value.goal,
      deadline: form.value.deadline,
      image: form.value.image,
      media: form.value.media
    }

    if (isEditMode.value) {
      // Update existing campaign
      await campaignApi.update(campaignId.value, campaignData)
      toastStore.success('Campaign updated successfully!')
    } else {
      // Create new campaign
      await campaignApi.create(campaignData)
      toastStore.success('Campaign created successfully!')
    }
    
    // Redirect to campaign management dashboard
    router.push('/campaign-management-dashboard')
  } catch (error: any) {
    console.error('Campaign operation error:', error)
    
    // Handle validation errors
    if (error.message && error.message.includes('{')) {
      try {
        const errorData = JSON.parse(error.message)
        if (errorData.errors) {
          // Show first validation error
          const firstError = Object.values(errorData.errors)[0] as string[]
          toastStore.error(firstError[0] || 'Validation error occurred')
          return
        }
      } catch (parseError) {
        // If JSON parsing fails, show the raw error
        toastStore.error(error.message || `Failed to ${isEditMode.value ? 'update' : 'create'} campaign`)
      }
    } else {
      toastStore.error(error.message || `Failed to ${isEditMode.value ? 'update' : 'create'} campaign`)
    }
  } finally {
    submitting.value = false
  }
}

onMounted(() => {
  loadCampaignData()
})
</script>
