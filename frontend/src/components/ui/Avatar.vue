<template>
  <div 
    :class="[
      'relative flex items-center justify-center rounded-full overflow-hidden',
      sizeClasses,
      { 'cursor-pointer': clickable }
    ]"
    @click="$emit('click')"
  >
    <!-- Avatar Image -->
    <img 
      v-if="src"
      :src="src" 
      :alt="name"
      class="w-full h-full object-cover"
      @error="handleImageError"
    />
    
    <!-- Fallback with Initials -->
    <div 
      v-else
      :class="[
        'w-full h-full flex items-center justify-center font-bold text-white',
        backgroundColorClass,
        textSizeClass
      ]"
    >
      {{ initials }}
    </div>
    
    <!-- Overlay (for edit functionality) -->
    <div 
      v-if="showEditOverlay && clickable"
      class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-200"
    >
      <svg class="w-1/3 h-1/3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
      </svg>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'

interface Props {
  src?: string
  name: string
  size?: 'xs' | 'sm' | 'md' | 'lg' | 'xl' | '2xl'
  clickable?: boolean
  showEditOverlay?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  size: 'md',
  clickable: false,
  showEditOverlay: false
})

defineEmits<{
  (e: 'click'): void
}>()

const imageError = ref(false)

// Generate initials from name
const initials = computed(() => {
  if (!props.name) return '??'
  
  const words = props.name.trim().split(/\s+/)
  if (words.length === 1) {
    // Single word - take first two characters
    return words[0].substring(0, 2).toUpperCase()
  } else {
    // Multiple words - take first character of first two words
    return (words[0].charAt(0) + words[1].charAt(0)).toUpperCase()
  }
})

// Generate consistent background color based on name
const backgroundColorClass = computed(() => {
  if (!props.name) return 'bg-gray-500'
  
  // Generate a hash from the name
  let hash = 0
  for (let i = 0; i < props.name.length; i++) {
    hash = props.name.charCodeAt(i) + ((hash << 5) - hash)
  }
  
  // Use the hash to select from a predefined set of colors
  const colors = [
    'bg-red-500',
    'bg-orange-500', 
    'bg-amber-500',
    'bg-yellow-500',
    'bg-lime-500',
    'bg-green-500',
    'bg-emerald-500',
    'bg-teal-500',
    'bg-cyan-500',
    'bg-sky-500',
    'bg-blue-500',
    'bg-indigo-500',
    'bg-violet-500',
    'bg-purple-500',
    'bg-fuchsia-500',
    'bg-pink-500',
    'bg-rose-500'
  ]
  
  const index = Math.abs(hash) % colors.length
  return colors[index]
})

// Size classes
const sizeClasses = computed(() => {
  const sizes = {
    'xs': 'w-6 h-6',
    'sm': 'w-8 h-8', 
    'md': 'w-12 h-12',
    'lg': 'w-16 h-16',
    'xl': 'w-20 h-20',
    '2xl': 'w-32 h-32'
  }
  return sizes[props.size]
})

// Text size classes
const textSizeClass = computed(() => {
  const sizes = {
    'xs': 'text-xs',
    'sm': 'text-xs',
    'md': 'text-sm',
    'lg': 'text-lg',
    'xl': 'text-xl',
    '2xl': 'text-2xl'
  }
  return sizes[props.size]
})

// Handle image load errors
function handleImageError() {
  imageError.value = true
}
</script>

<style scoped>
/* Ensure consistent sizing */
.w-6 { width: 1.5rem; height: 1.5rem; }
.w-8 { width: 2rem; height: 2rem; }
.w-12 { width: 3rem; height: 3rem; }
.w-16 { width: 4rem; height: 4rem; }
.w-20 { width: 5rem; height: 5rem; }
.w-32 { width: 8rem; height: 8rem; }
</style>