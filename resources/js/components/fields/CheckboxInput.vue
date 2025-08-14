<script setup>
const props = defineProps({
  label: String,
  modelValue: Boolean
})
const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <label>{{ label }}</label>
  <div style="display:flex;align-items:center;gap:8px">
    <input type="checkbox" :checked="modelValue" @change="e => emit('update:modelValue', e.target.checked)" />
    <span>{{ modelValue ? 'Так' : 'Ні' }}</span>
  </div>
</template>
