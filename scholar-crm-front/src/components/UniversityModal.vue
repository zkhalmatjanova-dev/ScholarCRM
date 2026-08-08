<script setup>
import { computed, reactive, watch } from 'vue'

const props = defineProps({
  mode: {
    type: String,
    default: 'add',
  },
  university: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['close', 'save'])

// Uses the existing files in src/assets/logo without renaming them.
const logoFiles = import.meta.glob('../assets/logo/*', {
  eager: true,
  import: 'default',
})

function logoByFileStem(stem) {
  const match = Object.entries(logoFiles).find(([path]) => {
    const filename = path.split('/').pop() || ''
    const fileStem = filename.replace(/\.[^.]+$/, '')
    return fileStem === stem
  })

  return match?.[1] || ''
}

const universityLogos = {
  'International Islamic Academy of Uzbekistan': logoByFileStem('IIAU_logo'),
  'İstanbul Üniversitesi': logoByFileStem('IU_logo'),
  'Nazarbayev University': logoByFileStem('NU_logo'),
  'University of Washington': logoByFileStem('WU_logo'),
}

const form = reactive({
  id: '',
  name: '',
  country: '',
  city: '',
  type: '',
  website: '',
  note: '',
})

watch(
  () => props.university,
  (value) => {
    Object.assign(form, {
      id: value?.id || '',
      name: value?.name || '',
      country: value?.country || '',
      city: value?.city || '',
      type: value?.type || '',
      website: value?.website || '',
      note: value?.note || '',
    })
  },
  { immediate: true },
)


const currentLogo = computed(() => {
  return props.university?.image || universityLogos[form.name] || ''
})

const universityInitials = computed(() => {
  const words = String(form.name || '')
    .trim()
    .split(/\s+/)
    .filter(Boolean)

  if (!words.length) return 'U'
  if (words.length === 1) return words[0].slice(0, 2).toUpperCase()

  return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase()
})

function submit() {
  if (!form.name || !form.country || !form.city) return
  emit('save', { ...form })
}
</script>

<template>
  <div class="modal-overlay">
    <section class="form-modal">
      <header class="modal-header">
        <div>
          <div class="modal-eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add University' : 'Edit University' }}</h2>
        </div>
        <button type="button" class="modal-close" @click="emit('close')">×</button>
      </header>

      <div class="modal-university-preview">
        <img
          v-if="currentLogo"
          :src="currentLogo"
          :alt="`${form.name || 'University'} logo`"
          class="modal-university-logo"
        />

        <div
          v-else
          class="modal-university-fallback"
        >
          {{ universityInitials }}
        </div>

        <div class="modal-university-copy">
          <strong>{{ form.name || 'New University' }}</strong>
          <span>{{ form.country || 'University profile' }}</span>
        </div>
      </div>

      <form @submit.prevent="submit">
        <label>Name* <input v-model="form.name" required /></label>
        <label>Country* <input v-model="form.country" required /></label>
        <label>City* <input v-model="form.city" required /></label>
        <label>Type <input v-model="form.type" /></label>
        <label>Website <input v-model="form.website" type="url" /></label>
        <label>Note <textarea v-model="form.note" rows="3"></textarea></label>

        <button type="submit" class="modal-primary">
          {{ mode === 'add' ? 'Add University' : 'Save Changes' }}
        </button>
      </form>
    </section>
  </div>
</template>


<style scoped>
.modal-university-preview {
  display: flex;
  align-items: center;
  gap: 12px;
  margin: 0 0 16px;
  padding: 12px 14px;
  border: 1px solid #e8edf3;
  border-radius: 8px;
  background: #f8fafc;
}

.modal-university-logo,
.modal-university-fallback {
  width: 56px;
  height: 56px;
  flex: 0 0 56px;
  border-radius: 50%;
}

.modal-university-logo {
  object-fit: contain;
  padding: 4px;
  background: #fff;
  border: 1px solid #e3e9ef;
}

.modal-university-fallback {
  display: grid;
  place-items: center;
  background: #edf5fb;
  color: #6f8fac;
  font-size: 14px;
  font-weight: 700;
}

.modal-university-copy {
  min-width: 0;
  display: grid;
  gap: 3px;
}

.modal-university-copy strong {
  color: #172b4d;
  font-size: 13px;
}

.modal-university-copy span {
  color: #7d8da3;
  font-size: 10px;
}
</style>
