
<template>
  <div class="bg-white border rounded-lg p-4 space-y-6">
    <h3 class="font-semibold">Content & Media</h3>
    
    <!-- Campaign Cover Image Upload -->
    <div class="space-y-3">
      <label class="block text-sm font-medium">Campaign Cover Image</label>
      <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-400 transition-colors">
        <div v-if="!model.image" class="space-y-3">
          <div class="mx-auto w-12 h-12 text-gray-400">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
            </svg>
          </div>
          <div>
            <p class="text-sm text-gray-600">Click to upload or drag and drop</p>
            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF, WEBP up to 5MB</p>
            <p class="text-xs text-gray-500">Recommended: 1200x675 (16:9 ratio)</p>
          </div>
          <input
            ref="fileInput"
            type="file"
            accept="image/*"
            class="hidden"
            @change="handleFileUpload"
          />
          <button
            @click="$refs.fileInput.click()"
            class="mt-3 px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
            :disabled="uploading"
          >
            {{ uploading ? 'Uploading...' : 'Choose Image' }}
          </button>
        </div>
        
        <div v-else class="space-y-3">
          <div class="relative inline-block">
            <img 
              :src="model.image" 
              class="w-full max-w-md h-auto rounded-lg shadow-md" 
              alt="Campaign cover"
              @load="imageLoaded = true"
              @error="handleImageError"
              :class="{ 'opacity-0': !imageLoaded }"
            />
            <div v-if="!imageLoaded" class="absolute inset-0 flex items-center justify-center bg-gray-100 rounded-lg">
              <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            </div>
            <button
              @click="removeCoverImage"
              class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-colors"
            >
              ×
            </button>
          </div>
          <p class="text-sm text-gray-600">Cover image uploaded successfully</p>
        </div>
      </div>
    </div>


  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useToastStore } from '@/stores/toast'
import { uploadApi } from '@/services/api'

const props = defineProps<{ modelValue: any }>()
const emit = defineEmits<{ (e: 'update:modelValue', v: any): void }>()
const model = computed({ get: () => props.modelValue, set: v => emit('update:modelValue', v) })

const toastStore = useToastStore()
const fileInput = ref<HTMLInputElement>()
const uploading = ref(false)
const imageLoaded = ref(false)

async function handleFileUpload(event: Event) {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  
  if (!file) return
  
  // Validate file type
  if (!file.type.startsWith('image/')) {
    toastStore.error('Please select a valid image file')
    return
  }
  
  // Validate file size (5MB)
  if (file.size > 5 * 1024 * 1024) {
    toastStore.error('Image size must be less than 5MB')
    return
  }
  
  uploading.value = true
  
  try {
    const result = await uploadApi.uploadCampaignImage(file)
    
    if (result.success) {
      model.value.image = result.url
      imageLoaded.value = false // Reset for new image
      toastStore.success('Image uploaded successfully!')
    } else {
      toastStore.error(result.message || 'Upload failed')
    }
  } catch (error: any) {
    console.error('Upload error:', error)
    
    // Handle specific error cases
    if (error.message.includes('Failed to fetch')) {
      toastStore.error('Network error: Please check your connection and try again')
    } else if (error.message.includes('413')) {
      toastStore.error('File too large: Please select an image smaller than 5MB')
    } else if (error.message.includes('415')) {
      toastStore.error('Invalid file type: Please select a valid image file (PNG, JPG, GIF, WEBP)')
    } else {
      toastStore.error(error.message || 'Failed to upload image')
    }
  } finally {
    uploading.value = false
    // Reset file input
    if (fileInput.value) {
      fileInput.value.value = ''
    }
  }
}

function removeCoverImage() {
  model.value.image = ''
  imageLoaded.value = false
}

function handleImageError() {
  imageLoaded.value = false
  toastStore.error('Failed to load image. Please try uploading again.')
}
</script>
