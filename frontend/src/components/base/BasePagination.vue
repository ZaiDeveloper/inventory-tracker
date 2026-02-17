<script setup lang="ts">
import { computed } from 'vue'
import type { Pagination } from '@/types'

const props = defineProps<{
  pagination: Pagination | null
  loading?: boolean
}>()

const emit = defineEmits(['change'])

const from = computed(() => {
  if (!props.pagination) return 0
  return (props.pagination.current_page - 1) * props.pagination.page_size + 1
})

const to = computed(() => {
  if (!props.pagination) return 0
  return Math.min(props.pagination.current_page * props.pagination.page_size, props.pagination.total_record)
})
</script>

<template>
  <div v-if="pagination" class="p-4 border-t border-gray-200 flex items-center justify-between">
    <div class="text-xs text-gray-500">
      Showing {{ from }} to {{ to }} of {{ pagination.total_record }} entries
    </div>
    <div class="flex items-center gap-1">
      <button 
        @click="emit('change', pagination.current_page - 1)"
        :disabled="pagination.current_page === 1 || loading"
        class="px-3 py-1 text-sm font-medium text-blue-600 hover:text-blue-800 disabled:text-gray-400 transition-colors"
      >
        Previous
      </button>

      <div class="flex items-center justify-center w-8 h-8 bg-[#1abca1] text-white rounded font-bold text-sm shadow-sm select-none">
        {{ pagination.current_page }}
      </div>

      <button 
        @click="emit('change', pagination.current_page + 1)"
        :disabled="!pagination.has_more_page || loading"
        class="px-3 py-1 text-sm font-medium text-blue-600 hover:text-blue-800 disabled:text-gray-400 transition-colors"
      >
        Next
      </button>
    </div>
  </div>
</template>
