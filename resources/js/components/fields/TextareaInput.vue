<script setup>
const props = defineProps({
  label: String,
  modelValue: String,
  max: Number,
  placeholder: String
})
const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <label>{{ label }}</label>
  <textarea :maxlength="max" rows="5" :value="modelValue":placeholder="placeholder || label" @input="e => emit('update:modelValue', e.target.value)" />
  <div class="help">{{ (modelValue?.length || 0) }} / {{ max }}</div>
</template>
