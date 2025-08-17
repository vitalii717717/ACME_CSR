
<template>
  <div class="bg-card border rounded-lg p-4 relative">
    <div class="flex flex-col md:flex-row md:items-center gap-3">
      <div class="flex-1">
        <input
          v-model="localQuery"
          @input="onInput"
          placeholder="Search campaigns..."
          class="w-full border rounded px-3 py-2"
        />
      </div>



      <div class="inline-flex border rounded overflow-hidden">
        <button :class="tab('grid')" @click="$emit('update:view-mode','grid')">Grid</button>
        <button :class="tab('list')" @click="$emit('update:view-mode','list')">List</button>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, watch } from 'vue'

const props = defineProps<{ searchQuery:string, viewMode:'grid'|'list' }>()
const emit = defineEmits<{ (e:'update:search-query', v:string):void, (e:'update:view-mode', v:'grid'|'list'):void }>()

const localQuery = ref(props.searchQuery)
watch(() => props.searchQuery, v => localQuery.value = v)

function tab(m:'grid'|'list'){ return ['px-3 py-2 text-sm', m===props.viewMode ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'].join(' ') }

function onInput(){
  emit('update:search-query', localQuery.value)
}
</script>
