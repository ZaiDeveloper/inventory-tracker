<script setup lang="ts">
import BaseInput from '@/components/base/BaseInput.vue'

defineProps<{
  modelValue: string
}>()

const emit = defineEmits(['update:modelValue', 'search'])

const onInput = (value: string) => {
  emit('update:modelValue', value)
  emit('search')
}
</script>

<template>
  <div class="relative max-w-sm w-full">
    <BaseInput 
      :modelValue="modelValue"
      @update:modelValue="onInput"
      placeholder="Search"
    />
  </div>
</template>
