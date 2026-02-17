<script setup lang="ts">
defineProps<{
  columns: { key: string; label: string; class?: string; sortable?: boolean }[]
  items: any[]
  loading?: boolean
  sortBy?: string
  sortOrder?: 'asc' | 'desc'
}>()

const emit = defineEmits(['sort'])
</script>

<template>
  <div class="overflow-x-auto">
    <table class="w-full text-left text-sm text-gray-600">
      <thead class="bg-blue-50/50 text-gray-700 uppercase font-semibold text-xs tracking-wider border-b border-gray-200">
        <tr>
          <th 
            v-for="col in columns" 
            :key="col.key" 
            :class="[
              'px-6 py-4 transition-colors', 
              col.class,
              col.sortable ? 'cursor-pointer hover:bg-blue-100/50 select-none' : ''
            ]"
            @click="col.sortable && emit('sort', col.key)"
          >
            <div class="flex items-center gap-2">
              {{ col.label }}
              <div v-if="col.sortable" class="flex flex-col text-gray-400">
                <svg 
                  xmlns="http://www.w3.org/2000/svg" 
                  class="h-2.5 w-2.5" 
                  :class="{ 'text-blue-600': sortBy === col.key && sortOrder === 'asc' }"
                  fill="none" viewBox="0 0 24 24" stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M5 15l7-7 7 7" />
                </svg>
                <svg 
                  xmlns="http://www.w3.org/2000/svg" 
                  class="h-2.5 w-2.5" 
                  :class="{ 'text-blue-600': sortBy === col.key && sortOrder === 'desc' }"
                  fill="none" viewBox="0 0 24 24" stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-200">
        <tr v-if="loading" v-for="i in 5" :key="i" class="animate-pulse">
          <td v-for="col in columns" :key="col.key" class="px-6 py-4">
            <div class="h-4 bg-gray-200 rounded w-full"></div>
          </td>
        </tr>
        <tr v-else-if="items.length === 0">
          <td :colspan="columns.length" class="px-6 py-12 text-center text-gray-500 italic">
            No items found.
          </td>
        </tr>
        <tr v-if="!loading" v-for="(item, index) in items" :key="item.id || index" class="hover:bg-blue-50/30 transition-colors">
          <td v-for="col in columns" :key="col.key" :class="['px-6 py-4', col.class]">
            <slot :name="col.key" :item="item">
              {{ item[col.key] }}
            </slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
