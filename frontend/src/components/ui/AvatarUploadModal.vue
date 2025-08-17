<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 flex items-center justify-center">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm" @click="$emit('close')"></div>
    
    <!-- Modal -->
    <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b">
        <h2 class="text-xl font-semibold">Update Profile Picture</h2>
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
      <div class="p-6">
        <!-- Step 1: File Selection -->
        <div v-if="step === 'select'" class="text-center">
          <div class="mb-6">
            <div class="w-24 h-24 mx-auto bg-gray-200 rounded-full flex items-center justify-center mb-4">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
              </svg>
            </div>
            <p class="text-gray-600 mb-4">Choose a photo to upload</p>
            <p class="text-sm text-gray-500 mb-6">JPG, PNG or GIF. Max size 5MB.</p>
          </div>
          
          <!-- File Input -->
          <input
            ref="fileInput"
            type="file"
            accept="image/*"
            @change="handleFileSelect"
            class="hidden"
          />
          
          <div class="space-y-3">
            <button
              @click="$refs.fileInput.click()"
              class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
            >
              Choose Photo
            </button>
            <button
              @click="$emit('close')"
              class="w-full px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
            >
              Cancel
            </button>
          </div>
        </div>

        <!-- Step 2: Crop Image -->
        <div v-else-if="step === 'crop'" class="space-y-6">
          <div class="text-center">
            <p class="text-gray-600 mb-4">Crop your photo</p>
            <p class="text-sm text-gray-500">Drag to reposition, scroll to zoom</p>
          </div>
          
          <!-- Crop Container -->
          <div class="relative">
            <div 
              ref="cropContainer"
              class="relative w-80 h-80 mx-auto border-2 border-gray-300 rounded-lg overflow-hidden bg-gray-100"
              @mousedown="startDrag"
              @wheel.prevent="handleZoom"
            >
              <img
                ref="cropImage"
                :src="selectedImageUrl"
                alt="Crop preview"
                class="absolute cursor-move select-none"
                :style="imageStyle"
                @dragstart.prevent
              />
              
              <!-- Crop Overlay -->
              <div class="absolute inset-0 pointer-events-none">
                <!-- Dark overlay -->
                <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                <!-- Crop circle -->
                <div 
                  class="absolute border-4 border-white rounded-full shadow-lg"
                  :style="cropCircleStyle"
                ></div>
              </div>
            </div>
          </div>
          
          <!-- Preview -->
          <div class="text-center">
            <p class="text-sm text-gray-600 mb-3">Preview</p>
            <div class="w-20 h-20 mx-auto rounded-full overflow-hidden border-2 border-gray-200">
              <canvas
                ref="previewCanvas"
                width="80"
                height="80"
                class="w-full h-full"
              ></canvas>
            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex gap-3">
            <button
              @click="step = 'select'"
              class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
            >
              Back
            </button>
            <button
              @click="saveAvatar"
              :disabled="uploading"
              class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50"
            >
              {{ uploading ? 'Uploading...' : 'Save' }}
            </button>
          </div>
        </div>

        <!-- Step 3: Uploading -->
        <div v-else-if="step === 'uploading'" class="text-center py-8">
          <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
          <p class="text-gray-600">Uploading your photo...</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, nextTick, watch } from 'vue'
import { useToastStore } from '@/stores/toast'
import { uploadApi } from '@/services/api'

const props = defineProps<{
  isOpen: boolean
}>()

const emit = defineEmits<{
  (e: 'close'): void
  (e: 'uploaded', url: string): void
}>()

const toastStore = useToastStore()

// State
const step = ref<'select' | 'crop' | 'uploading'>('select')
const selectedFile = ref<File | null>(null)
const selectedImageUrl = ref('')
const uploading = ref(false)

// Crop state
const imagePosition = ref({ x: 0, y: 0 })
const imageScale = ref(1)
const isDragging = ref(false)
const dragStart = ref({ x: 0, y: 0 })
const cropSize = 200 // Size of the crop circle

// Refs
const fileInput = ref<HTMLInputElement>()
const cropContainer = ref<HTMLDivElement>()
const cropImage = ref<HTMLImageElement>()
const previewCanvas = ref<HTMLCanvasElement>()

// Computed styles
const imageStyle = computed(() => ({
  transform: `translate(${imagePosition.value.x}px, ${imagePosition.value.y}px) scale(${imageScale.value})`,
  transformOrigin: 'center center'
}))

const cropCircleStyle = computed(() => {
  const containerSize = 320 // 80 * 4 (w-80 = 320px)
  const top = (containerSize - cropSize) / 2
  const left = (containerSize - cropSize) / 2
  
  return {
    top: `${top}px`,
    left: `${left}px`,
    width: `${cropSize}px`,
    height: `${cropSize}px`
  }
})

// Watch for modal open/close to reset state
watch(() => props.isOpen, (isOpen) => {
  if (!isOpen) {
    resetState()
  }
})

// File handling
function handleFileSelect(event: Event) {
  const target = event.target as HTMLInputElement
  const file = target.files?.[0]
  
  if (!file) return
  
  // Validate file type
  if (!file.type.startsWith('image/')) {
    toastStore.error('Please select an image file')
    return
  }
  
  // Validate file size (5MB)
  if (file.size > 5 * 1024 * 1024) {
    toastStore.error('File size must be less than 5MB')
    return
  }
  
  selectedFile.value = file
  selectedImageUrl.value = URL.createObjectURL(file)
  step.value = 'crop'
  
  // Reset crop state
  imagePosition.value = { x: 0, y: 0 }
  imageScale.value = 1
  
  nextTick(() => {
    setupCropImage()
  })
}

// Setup crop image
function setupCropImage() {
  if (!cropImage.value) return
  
  cropImage.value.onload = () => {
    centerAndScaleImage()
    updatePreview()
  }
}

// Center and scale image to fit crop area
function centerAndScaleImage() {
  if (!cropImage.value || !cropContainer.value) return
  
  const img = cropImage.value
  const container = cropContainer.value
  
  const containerWidth = container.clientWidth
  const containerHeight = container.clientHeight
  const imgWidth = img.naturalWidth
  const imgHeight = img.naturalHeight
  
  // Calculate scale to ensure the image covers the crop circle
  const scaleX = cropSize / imgWidth
  const scaleY = cropSize / imgHeight
  const minScale = Math.max(scaleX, scaleY, 0.5) // Minimum scale to cover crop area
  
  imageScale.value = minScale
  
  // Center the image
  imagePosition.value = {
    x: (containerWidth - imgWidth * minScale) / 2,
    y: (containerHeight - imgHeight * minScale) / 2
  }
  
  nextTick(() => {
    updatePreview()
  })
}

// Drag handling
function startDrag(event: MouseEvent) {
  if (!cropImage.value) return
  
  isDragging.value = true
  dragStart.value = {
    x: event.clientX - imagePosition.value.x,
    y: event.clientY - imagePosition.value.y
  }
  
  document.addEventListener('mousemove', handleDrag)
  document.addEventListener('mouseup', stopDrag)
}

function handleDrag(event: MouseEvent) {
  if (!isDragging.value) return
  
  const newX = event.clientX - dragStart.value.x
  const newY = event.clientY - dragStart.value.y
  
  imagePosition.value = { x: newX, y: newY }
  updatePreview()
}

function stopDrag() {
  isDragging.value = false
  document.removeEventListener('mousemove', handleDrag)
  document.removeEventListener('mouseup', stopDrag)
}

// Zoom handling
function handleZoom(event: WheelEvent) {
  event.preventDefault()
  
  const delta = event.deltaY > 0 ? -0.1 : 0.1
  const newScale = Math.max(0.5, Math.min(3, imageScale.value + delta))
  
  imageScale.value = newScale
  updatePreview()
}

// Update preview canvas
function updatePreview() {
  if (!previewCanvas.value || !cropImage.value || !cropContainer.value) return
  
  const canvas = previewCanvas.value
  const ctx = canvas.getContext('2d')
  if (!ctx) return
  
  const img = cropImage.value
  const container = cropContainer.value
  
  // Clear canvas
  ctx.clearRect(0, 0, 80, 80)
  
  // Calculate crop area in image coordinates
  const containerRect = container.getBoundingClientRect()
  const cropCenterX = containerRect.width / 2
  const cropCenterY = containerRect.height / 2
  const cropRadius = cropSize / 2
  
  // Convert to image coordinates
  const imgCenterX = (cropCenterX - imagePosition.value.x) / imageScale.value
  const imgCenterY = (cropCenterY - imagePosition.value.y) / imageScale.value
  const imgRadius = cropRadius / imageScale.value
  
  // Draw cropped image on canvas
  ctx.save()
  ctx.beginPath()
  ctx.arc(40, 40, 40, 0, 2 * Math.PI)
  ctx.clip()
  
  const sourceX = imgCenterX - imgRadius
  const sourceY = imgCenterY - imgRadius
  const sourceWidth = imgRadius * 2
  const sourceHeight = imgRadius * 2
  
  ctx.drawImage(
    img,
    sourceX, sourceY, sourceWidth, sourceHeight,
    0, 0, 80, 80
  )
  
  ctx.restore()
}

// Save avatar
async function saveAvatar() {
  if (!previewCanvas.value || !selectedFile.value) return
  
  uploading.value = true
  step.value = 'uploading'
  
  try {
    // Convert canvas to blob
    const canvas = document.createElement('canvas')
    canvas.width = 200
    canvas.height = 200
    const ctx = canvas.getContext('2d')
    
    if (!ctx || !cropImage.value) throw new Error('Failed to create canvas context')
    
    // Draw the cropped image at full resolution
    const img = cropImage.value
    const container = cropContainer.value!
    
    const cropCenterX = container.clientWidth / 2
    const cropCenterY = container.clientHeight / 2
    const cropRadius = cropSize / 2
    
    const imgCenterX = (cropCenterX - imagePosition.value.x) / imageScale.value
    const imgCenterY = (cropCenterY - imagePosition.value.y) / imageScale.value
    const imgRadius = cropRadius / imageScale.value
    
    ctx.save()
    ctx.beginPath()
    ctx.arc(100, 100, 100, 0, 2 * Math.PI)
    ctx.clip()
    
    const sourceX = imgCenterX - imgRadius
    const sourceY = imgCenterY - imgRadius
    const sourceWidth = imgRadius * 2
    const sourceHeight = imgRadius * 2
    
    ctx.drawImage(
      img,
      sourceX, sourceY, sourceWidth, sourceHeight,
      0, 0, 200, 200
    )
    
    ctx.restore()
    
    // Convert to blob
    const blob = await new Promise<Blob>((resolve) => {
      canvas.toBlob((blob) => {
        resolve(blob!)
      }, 'image/jpeg', 0.9)
    })
    
    // Create file from blob
    const croppedFile = new File([blob], 'avatar.jpg', { type: 'image/jpeg' })
    
    // Upload the file
    const response = await uploadApi.uploadAvatar(croppedFile)
    
    emit('uploaded', response.url)
    emit('close')
    
    toastStore.success('Profile picture updated successfully!')
    
  } catch (error: any) {
    console.error('Avatar upload error:', error)
    toastStore.error('Failed to upload avatar. Please try again.')
    step.value = 'crop'
  } finally {
    uploading.value = false
  }
}

// Reset state
function resetState() {
  step.value = 'select'
  selectedFile.value = null
  selectedImageUrl.value = ''
  uploading.value = false
  imagePosition.value = { x: 0, y: 0 }
  imageScale.value = 1
  
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}
</script>

<style scoped>
.crop-container {
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
}
</style>