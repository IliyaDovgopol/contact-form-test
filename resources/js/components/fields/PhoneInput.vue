<script setup>
import { onMounted, ref, watch, onBeforeUnmount } from 'vue'
import intlTelInput from 'intl-tel-input'

const props = defineProps({
  label: String,
  modelValue: String,
  placeholder: String
})
const emit = defineEmits(['update:modelValue'])

const inputRef = ref(null)
let iti

onMounted(() => {
  iti = intlTelInput(inputRef.value, {
    initialCountry: 'ua',
    nationalMode: false,
    autoPlaceholder: 'aggressive',
    utilsScript: undefined, // упрощаем
  })
  if (props.modelValue) {
    inputRef.value.value = props.modelValue
  }

  inputRef.value.addEventListener('input', sync)
  inputRef.value.addEventListener('countrychange', sync)
})

onBeforeUnmount(() => {
  if (inputRef.value) {
    inputRef.value.removeEventListener('input', sync)
    inputRef.value.removeEventListener('countrychange', sync)
  }
  iti?.destroy()
})

function sync() {
  try {
    const num = iti.getNumber() || inputRef.value.value
    emit('update:modelValue', num)
  } catch {
    emit('update:modelValue', inputRef.value.value)
  }
}

watch(() => props.modelValue, (v) => {
  if (inputRef.value && inputRef.value.value !== v) {
    inputRef.value.value = v || ''
  }
})
</script>

<template>
  <label>{{ label }}</label>
  <input ref="inputRef" type="tel" :placeholder="placeholder || label"/>
</template>
