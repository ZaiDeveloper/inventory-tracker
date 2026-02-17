<script setup lang="ts">
import { ref } from 'vue'
import { productService } from '@/services/productService'

const emit = defineEmits(['upload-success'])

const fileInput = ref<HTMLInputElement | null>(null)
const selectedFile = ref<File | null>(null)
const uploading = ref(false)
const message = ref('')
const error = ref('')

const handleFileSelect = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (!target.files || target.files.length === 0) {
    selectedFile.value = null
    return
  }
  selectedFile.value = target.files[0]
  message.value = ''
  error.value = ''
}

const uploadFile = async () => {
  if (!selectedFile.value) return

  uploading.value = true
  message.value = 'Uploading and processing file...'
  error.value = ''

  const formData = new FormData()
  formData.append('file', selectedFile.value)

  try {
    const response = await productService.uploadProducts(formData)
    message.value = response.data.message || 'File uploaded successfully!'
    emit('upload-success')
    selectedFile.value = null
    if (fileInput.value) fileInput.value.value = ''
  } catch (err: any) {
    error.value = err.response?.data?.message || 'Failed to upload file. Please check the Excel format.'
    message.value = ''
  } finally {
    uploading.value = false
  }
}
</script>

<template>
  <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex flex-col gap-6">
      <div>
        <h2 class="text-xl font-bold text-gray-800">Bulk Inventory Upload</h2>
        <p class="text-sm text-gray-500">Update your stock levels by uploading an Excel (.xlsx) file.</p>
      </div>

      <div class="flex flex-wrap items-center gap-4 max-w-lg">
        <!-- Custom File Input Group -->
        <div class="flex flex-1 min-w-[300px] border border-gray-300 rounded-lg overflow-hidden h-11 bg-white focus-within:ring-2 focus-within:ring-[#1abca1]/20 focus-within:border-[#1abca1] transition-all">
          <button 
            type="button"
            @click="fileInput?.click()"
            class="bg-gray-100 px-6 h-full text-sm font-semibold text-gray-700 hover:bg-gray-200 border-r border-gray-300 transition-colors shrink-0"
          >
            Choose File
          </button>
          <div class="flex-1 px-4 flex items-center text-sm text-gray-600 truncate">
            {{ selectedFile ? selectedFile.name : 'No file chosen' }}
          </div>
          <input 
            ref="fileInput"
            type="file" 
            accept=".xlsx" 
            class="hidden" 
            @change="handleFileSelect"
          />
        </div>

        <!-- Upload Button -->
        <button 
          @click="uploadFile"
          :disabled="!selectedFile || uploading"
          class="bg-[#1abca1] hover:bg-[#16a085] disabled:bg-gray-300 text-white px-8 h-11 rounded-lg font-bold flex items-center justify-center gap-2 transition-all shadow-sm active:transform active:scale-95 min-w-[140px]"
        >
          <span v-if="uploading" class="animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
          <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
          </svg>
          {{ uploading ? 'Uploading...' : 'Upload' }}
        </button>
      </div>

      <!-- Feedback Messages -->
      <div v-if="message" class="flex items-center gap-3 text-sm text-teal-700 bg-teal-50 p-4 rounded-xl border border-teal-100 font-medium animate-in fade-in slide-in-from-top-2">
        <div class="p-1 bg-teal-100 rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        {{ message }}
      </div>

      <div v-if="error" class="flex items-center gap-3 text-sm text-red-700 bg-red-50 p-4 rounded-xl border border-red-100 font-medium animate-in fade-in slide-in-from-top-2">
        <div class="p-1 bg-red-100 rounded-full">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </div>
        {{ error }}
      </div>
    </div>
  </div>
</template>
