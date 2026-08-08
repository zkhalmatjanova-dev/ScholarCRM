<script setup>
import { computed, reactive, watch } from 'vue'

import profCoruk from '../assets/icons/prof_coruk.png'
import profMawkanuli from '../assets/icons/prof_mawkanuli.png'
import profErkinov from '../assets/icons/prof_erkinov.png'
import profSchamiloglu from '../assets/icons/prof_schamiloglu.png'

const props = defineProps({
  mode: {
    type: String,
    default: 'add',
  },
  professor: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close', 'save'])

const professorImages = {
  'Prof. Dr. Ali Şükrü Çoruk': profCoruk,
  'Dr. Talant Mawkanuli': profMawkanuli,
  'Prof. Aftandil Erkinov': profErkinov,
  'Prof. Uli Schamiloglu': profSchamiloglu,
}

const form = reactive({
  id: '',
  name: '',
  email: '',
  university: '',
  country: '',
  city: '',
  position: '',
  department: '',
  specialty: '',
  office: '',
  source: '',
})

watch(
  () => props.professor,
  (value) => {
    Object.assign(form, {
      id: value?.id || '',
      name: value?.name || '',
      email: value?.email || '',
      university: value?.university || '',
      country: value?.country || '',
      city: value?.city || '',
      position: value?.position || '',
      department: value?.department || '',
      specialty: value?.specialty || '',
      office: value?.office || '',
      source: value?.source || '',
    })
  },
  { immediate: true },
)

const avatar = computed(() => {
  return props.professor?.image || professorImages[form.name] || ''
})

const initials = computed(() => {
  const cleaned = String(form.name || '')
    .replace(/\b(Prof|Dr)\.?\b/gi, '')
    .trim()

  const words = cleaned.split(/\s+/).filter(Boolean)

  if (!words.length) return 'P'
  if (words.length === 1) return words[0].slice(0, 2).toUpperCase()

  return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase()
})

function submit() {
  if (!form.name || !form.university || !form.country) return
  emit('save', { ...form })
}
</script>

<template>
  <div class="modal-overlay">
    <section class="form-modal">
      <header class="modal-header">
        <div>
          <div class="modal-eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add Professor' : 'Edit Professor' }}</h2>
        </div>

        <button
          type="button"
          class="modal-close"
          @click="emit('close')"
        >
          ×
        </button>
      </header>

      <div class="modal-avatar-card">
        <img
          v-if="avatar"
          :src="avatar"
          :alt="form.name || 'Professor'"
          class="modal-avatar-image"
        />

        <div
          v-else
          class="modal-avatar-fallback"
        >
          {{ initials }}
        </div>

        <div class="modal-avatar-copy">
          <strong>{{ form.name || 'New Professor' }}</strong>
          <span>{{ form.email || 'Professor profile' }}</span>
        </div>
      </div>

      <form @submit.prevent="submit">
        <label>Name* <input v-model="form.name" required /></label>
        <label>Email <input v-model="form.email" type="email" /></label>
        <label>University* <input v-model="form.university" required /></label>
        <label>Country* <input v-model="form.country" required /></label>
        <label>City <input v-model="form.city" /></label>
        <label>Position <input v-model="form.position" /></label>
        <label>Department <input v-model="form.department" /></label>
        <label>Research field <input v-model="form.specialty" /></label>
        <label>Office <input v-model="form.office" /></label>
        <label>Official profile <input v-model="form.source" type="url" /></label>

        <button
          type="submit"
          class="modal-primary"
        >
          {{ mode === 'add' ? 'Add Professor' : 'Save Changes' }}
        </button>
      </form>
    </section>
  </div>
</template>

<style scoped>
.modal-avatar-card {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 0 0 16px;
  padding: 12px 14px;
  border: 1px solid #e8edf3;
  border-radius: 8px;
  background: #f8fafc;
}

.modal-avatar-image,
.modal-avatar-fallback {
  width: 52px;
  height: 52px;
  flex: 0 0 52px;
  border-radius: 50%;
}

.modal-avatar-image {
  object-fit: cover;
}

.modal-avatar-fallback {
  display: grid;
  place-items: center;
  background: #edf5fb;
  color: #6f8fac;
  font-size: 14px;
  font-weight: 700;
}

.modal-avatar-copy {
  min-width: 0;
  display: grid;
  gap: 3px;
}

.modal-avatar-copy strong {
  overflow: hidden;
  color: #172b4d;
  font-size: 13px;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.modal-avatar-copy span {
  overflow: hidden;
  color: #7d8da3;
  font-size: 10px;
  text-overflow: ellipsis;
  white-space: nowrap;
}
</style>
