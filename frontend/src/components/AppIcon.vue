
<template>
  <component :is="icon" v-bind="$attrs" />
</template>

<script setup lang="ts">
import * as icons from 'lucide-vue-next'
import { computed } from 'vue'

const props = withDefaults(defineProps<{ name?: string }>(), { name: 'HelpCircle' })
const icon = computed(() => (icons as any)[props.name] ?? icons.HelpCircle)
</script>
