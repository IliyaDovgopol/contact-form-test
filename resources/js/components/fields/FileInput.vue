<script setup>
import { ref } from 'vue'

const props = defineProps({
  label: { type: String, default: 'Додати резюме' },
  accept: String
})
const emit = defineEmits(['change'])

const inputEl = ref(null)
const fileName = ref('')

function onChange(e) {
  const file = e.target.files?.[0] || null
  fileName.value = file?.name || ''
  emit('change', file)
}
</script>

<template>
  <div class="file-input-debug">
    <input
      ref="inputEl"
      class="visually-hidden"
      type="file"
      :accept="accept"
      @change="onChange"
      id="cv-file"
    />

    <!-- супер-видимая кнопка -->
    <label for="cv-file" class="file-btn-debug">
      📎 {{ label }}
    </label>

    <div v-if="fileName" class="file-name-debug">Файл: {{ fileName }}</div>
  </div>
</template>

<style>
/* УБРАЛ scoped специально, чтобы ничего не резалось! */

.file-btn-debug {
  display: inline-block !important;
  padding: 12px 16px !important;
  border: 2px solid #000 !important;
  background: #fff !important;
  color: #000 !important;
  border-radius: 8px !important;
  font-weight: 600 !important;
  cursor: pointer !important;
}

.file-name-debug {
  margin-top: 8px !important;
  color: #000 !important;
  font-weight: 600 !important;
}

/* прячем реальный input */
.visually-hidden {
  position: absolute !important;
  width: 1px; height: 1px;
  margin: -1px; border: 0; padding: 0;
  white-space: nowrap; clip-path: inset(100%); clip: rect(0 0 0 0); overflow: hidden;
}
</style>
