<script setup>
import { reactive, ref, watch } from 'vue'
import axios from 'axios'
import TextInput from './fields/TextInput.vue'
import EmailInput from './fields/EmailInput.vue'
import PhoneInput from './fields/PhoneInput.vue'
import TextareaInput from './fields/TextareaInput.vue'
import CheckboxInput from './fields/CheckboxInput.vue'
import FileInput from './fields/FileInput.vue'

const form = reactive({
  name: '',
  email: '',
  phone: '',
  message: '',
  checkbox: false,
  file: null,
})

const errors = reactive({})
const loading = ref(false)
const success = ref('')

const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content')

async function submitForm() {
  success.value = ''
  Object.keys(errors).forEach(k => delete errors[k])
  loading.value = true
  try {
    const fd = new FormData()
    fd.append('_token', csrf)
    fd.append('name', form.name)
    fd.append('email', form.email)
    fd.append('phone', form.phone)
    if (form.message) fd.append('message', form.message)
    fd.append('checkbox', form.checkbox ? '1' : '0')
    if (form.checkbox && form.file) fd.append('file', form.file)

    const { data } = await axios.post('/contact', fd, {
      headers: { 'X-CSRF-TOKEN': csrf }
    })
    if (data?.ok) {
      success.value = data.message || 'Успіх!'
      // очистка формы
      form.name = ''
      form.email = ''
      form.phone = ''
      form.message = ''
      form.checkbox = false
      form.file = null
    }
  } catch (e) {
    if (e.response?.status === 422) {
      const v = e.response.data?.errors || {}
      Object.assign(errors, v)
    } else {
      errors._ = ['Сталася помилка. Спробуйте пізніше.']
    }
  } finally {
    loading.value = false
  }
}

// при изменении поля — удаляем конкретную ошибку
function clearError(field) { if (errors[field]) delete errors[field] }

// если сняли чекбокс — убираем файл и ошибку
watch(() => form.checkbox, (v) => {
  if (!v) {
    form.file = null
    if (errors.file) delete errors.file
  }
})
</script>

<template>
  <div>
    <h2 style="margin:0 0 12px;font-size:20px;">Contact us</h2>
    <p class="help">Поля Name, Email, Phone — обовʼязкові. Файл обовʼязковий лише якщо увімкнено чекбокс.</p>

    <div class="row" style="margin-top:14px">
      <div>
        <TextInput
            label="Name"
            placeholder="Ім’я та Прізвище"
            :max="35"
            :modelValue="form.name"
            @update:modelValue="v => { form.name = v; clearError('name') }"
            />
        <div v-if="errors.name" class="error">{{ errors.name[0] }}</div>
      </div>

      <div>
        <EmailInput label="Email" placeholder="Ваш Email" :max="35" :modelValue="form.email" @update:modelValue="v => { form.email = v; clearError('email') }" />
        <div v-if="errors.email" class="error">{{ errors.email[0] }}</div>
      </div>
    </div>

    <div class="row" style="margin-top:12px">
      <div>
        <PhoneInput label="Phone" placeholder="Ваш номер телефону" :modelValue="form.phone" @update:modelValue="v => { form.phone = v; clearError('phone') }" />
        <div v-if="errors.phone" class="error">{{ errors.phone[0] }}</div>
      </div>

      <div>
        <CheckboxInput
          label="Attach file?"
          :modelValue="form.checkbox"
          @update:modelValue="v => { form.checkbox = v; clearError('file') }"
        />
        <div class="help">Якщо увімкнено — прикріпіть зображення.</div>
      </div>
    </div>

    <div class="row-1" style="margin-top:12px">
      <div>
        <TextareaInput label="Message (optional)" placeholder="Супровідний лист" :max="500" :modelValue="form.message" @update:modelValue="v => { form.message = v; clearError('message') }" />
        <div v-if="errors.message" class="error">{{ errors.message[0] }}</div>
      </div>
    </div>

    

    <div v-if="errors._" class="error" style="margin-top:8px">{{ errors._[0] }}</div>

    <div class="actions">
    <div class="row-1" v-if="form.checkbox">
      <div>
        <FileInput
  label="Додати резюме"
  accept=".pdf,.doc,.docx"
  @change="file => form.cv = file"
/>
        <div v-if="errors.file" class="error">{{ errors.file[0] }}</div>
      </div>
    </div>
      <button class="btn" :disabled="loading" @click="submitForm">
        {{ loading ? 'Надсилаємо…' : 'Надіслати' }}
      </button>
      <span v-if="loading" class="help">Йде відправка…</span>
    </div>

    <div v-if="success" class="success">{{ success }}</div>
  </div>
</template>
