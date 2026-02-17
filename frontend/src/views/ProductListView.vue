<script setup lang="ts">
import ProductTable from '@/components/product/ProductTable.vue'
import ProductSearch from '@/components/product/ProductSearch.vue'
import ProductUpload from '@/components/product/ProductUpload.vue'
import BasePagination from '@/components/base/BasePagination.vue'
import { useProducts } from '@/composables/useProducts'

const { 
  products, 
  pagination, 
  loading, 
  searchQuery, 
  sortBy,
  sortOrder,
  fetchProducts, 
  handleSearch,
  toggleSort
} = useProducts()
</script>

<template>
  <div class="space-y-8">
    <ProductUpload @upload-success="fetchProducts(1)" />
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
      <div class="p-6 border-b border-gray-200 bg-gray-50 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <h2 class="text-xl font-semibold text-gray-800">Inventory Status</h2>
        <ProductSearch v-model="searchQuery" @search="handleSearch" />
      </div>

      <ProductTable 
        :products="products" 
        :loading="loading" 
        :sort-by="sortBy"
        :sort-order="sortOrder"
        @sort="toggleSort"
      />
      
      <BasePagination 
        :pagination="pagination" 
        :loading="loading" 
        @change="fetchProducts"
      />
    </div>
  </div>
</template>
