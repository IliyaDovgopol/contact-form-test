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
  <input
    :maxlength="max"
    type="text"
    :placeholder="placeholder || label"
    :value="modelValue"
    @input="e => emit('update:modelValue', e.target.value)"
  />
</template>

