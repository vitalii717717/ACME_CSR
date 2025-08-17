
<template>
  <button
    :class="['inline-flex items-center justify-center rounded-md text-sm font-medium transition-colors',
             'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2',
             sizeClass, variantClass, block ? 'w-full' : '', disabled ? 'opacity-50 cursor-not-allowed' : '']"
    :disabled="disabled"
    v-bind="$attrs"
  >
    <slot />
  </button>
</template>

<script setup lang="ts">
const props = withDefaults(defineProps<{
  variant?: 'default'|'secondary'|'outline'
  size?: 'sm'|'md'|'lg'
  block?: boolean
  disabled?: boolean
}>(), { variant: 'default', size: 'md', block: false, disabled: false })

const variantClass = {
  default: 'bg-black text-white hover:bg-black/90',
  secondary: 'bg-gray-100 hover:bg-gray-200',
  outline: 'border border-gray-300 hover:bg-gray-50'
}[props.variant]

const sizeClass = {
  sm: 'h-8 px-3',
  md: 'h-10 px-4',
  lg: 'h-12 px-6'
}[props.size]
</script>
