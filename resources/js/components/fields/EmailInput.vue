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
  <input :maxlength="max" type="email" :value="modelValue" :placeholder="placeholder || label" @input="e => emit('update:modelValue', e.target.value)" />
</template>
