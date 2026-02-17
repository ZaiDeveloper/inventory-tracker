<script setup lang="ts">
import BaseTable from '@/components/base/BaseTable.vue'
import type { Product } from '@/types'

defineProps<{
  products: Product[]
  loading?: boolean
  sortBy?: string
  sortOrder?: 'asc' | 'desc'
}>()

const emit = defineEmits(['sort'])

const columns = [
  { key: 'id', label: 'Product ID', sortable: true },
  { key: 'type', label: 'Type', sortable: true },
  { key: 'brand', label: 'Brand', sortable: true },
  { key: 'model', label: 'Model', sortable: true },
  { key: 'capacity', label: 'Capacity', sortable: true },
  { key: 'quantity', label: 'In Stock', sortable: true },
]
</script>

<template>
  <BaseTable 
    :columns="columns" 
    :items="products" 
    :loading="loading"
    :sort-by="sortBy"
    :sort-order="sortOrder"
    @sort="emit('sort', $event)"
  >
    <template #quantity="{ item }">
      <span 
        class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
        :class="item.quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
      >
        {{ item.quantity }} units
      </span>
    </template>
  </BaseTable>
</template>
