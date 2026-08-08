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
  outreachItem: {
    type: Object,
    default: null,
  },
  professors: {
    type: Array,
    default: () => [],
  },
  universities: {
    type: Array,
    default: () => [],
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
  professor: '',
  university: '',
  status: 'Research',
  channel: 'Email',
  nextAction: '',
  note: '',
})

watch(
  () => props.outreachItem,
  (value) => {
    Object.assign(form, {
      id: value?.id || '',
      professor: value?.professor || '',
      university: value?.university || '',
      status: value?.status || 'Research',
      channel: value?.channel || 'Email',
      nextAction: value?.nextAction || '',
      note: value?.note || '',
    })
  },
  { immediate: true },
)

const selectedProfessor = computed(() =>
  props.professors.find((item) => item.name === form.professor) || null,
)

const avatar = computed(() => {
  return selectedProfessor.value?.image || professorImages[form.professor] || ''
})

const selectedProfessorEmail = computed(
  () => selectedProfessor.value?.email || '',
)

const initials = computed(() => {
  const cleaned = String(form.professor || '')
    .replace(/\b(Prof|Dr)\.?\b/gi, '')
    .trim()

  const words = cleaned.split(/\s+/).filter(Boolean)

  if (!words.length) return 'P'
  if (words.length === 1) return words[0].slice(0, 2).toUpperCase()

  return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase()
})

function submit() {
  if (!form.professor || !form.university) return
  emit('save', { ...form })
}
</script>

<template>
  <div class="modal-overlay">
    <section class="form-modal">
      <header class="modal-header">
        <div>
          <div class="modal-eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add Outreach Record' : 'Edit Outreach Record' }}</h2>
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
          :alt="form.professor || 'Professor'"
          class="modal-avatar-image"
        />

        <div
          v-else
          class="modal-avatar-fallback"
        >
          {{ initials }}
        </div>

        <div class="modal-avatar-copy">
          <strong>{{ form.professor || 'Select Professor' }}</strong>
          <span>{{ selectedProfessorEmail || form.university || 'Outreach contact' }}</span>
        </div>
      </div>

      <form @submit.prevent="submit">
        <label>
          Professor*
          <select v-model="form.professor" required>
            <option value="" disabled>Select professor</option>
            <option
              v-for="item in professors"
              :key="item.id"
              :value="item.name"
            >
              {{ item.name }}
            </option>
          </select>
        </label>

        <label>
          University*
          <select v-model="form.university" required>
            <option value="" disabled>Select university</option>
            <option
              v-for="item in universities"
              :key="item.id"
              :value="item.name"
            >
              {{ item.name }}
            </option>
          </select>
        </label>

        <label>
          Status
          <select v-model="form.status">
            <option>Priority</option>
            <option>Research</option>
            <option>Contacted</option>
            <option>Waiting</option>
            <option>Completed</option>
          </select>
        </label>

        <label>Channel <input v-model="form.channel" /></label>
        <label>Next action <input v-model="form.nextAction" /></label>
        <label>Note <textarea v-model="form.note" rows="4"></textarea></label>

        <button
          type="submit"
          class="modal-primary"
        >
          {{ mode === 'add' ? 'Add Record' : 'Save Changes' }}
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
