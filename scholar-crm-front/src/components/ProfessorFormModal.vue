<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  mode: { type: String, default: 'add' },
  professor: { type: Object, default: null },
})

const emit = defineEmits(['close', 'save'])

const form = reactive({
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
  (p) => {
    Object.assign(form, {
      name: p?.name ?? '',
      email: p?.email ?? '',
      university: p?.university ?? '',
      country: p?.country ?? '',
      city: p?.city ?? '',
      position: p?.position ?? '',
      department: p?.department ?? '',
      specialty: p?.specialty ?? '',
      office: p?.office ?? '',
      source: p?.source ?? '',
    })
  },
  { immediate: true, deep: true },
)

function submit() {
  emit('save', {
    ...(props.professor ?? {}),
    ...form,
  })
}
</script>

<template>
  <div class="overlay">
    <section class="modal">
      <header>
        <div>
          <div class="eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add Professor' : 'Edit Professor' }}</h2>
        </div>
        <button type="button" @click="emit('close')">×</button>
      </header>

      <form @submit.prevent="submit">
        <label>Name*<input v-model="form.name" required /></label>
        <label>Email<input v-model="form.email" type="email" /></label>
        <label>University*<input v-model="form.university" required /></label>
        <label>Country*<input v-model="form.country" required /></label>
        <label>City<input v-model="form.city" /></label>
        <label>Position<input v-model="form.position" /></label>
        <label>Department<input v-model="form.department" /></label>
        <label>Specialty<input v-model="form.specialty" /></label>
        <label>Office<input v-model="form.office" /></label>
        <label>Official profile<input v-model="form.source" type="url" /></label>

        <button type="submit" class="accent">
          {{ mode === 'add' ? 'Add Professor' : 'Save Changes' }}
        </button>
      </form>
    </section>
  </div>
</template>

<style scoped>
.overlay {
  position: fixed;
  inset: 0;
  z-index: 1400;
  display: grid;
  place-items: center;
  background: rgba(0,0,0,.58);
}

.modal {
  width: min(430px, calc(100vw - 32px));
  max-height: calc(100vh - 48px);
  overflow: auto;
  border-radius: 6px;
  background: #fff;
  box-shadow: 0 18px 50px rgba(0,0,0,.34);
}

header {
  position: sticky;
  top: 0;
  z-index: 2;
  min-height: 72px;
  padding: 17px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid #eceff2;
  background: #fff;
}

.eyebrow { color: #9aa2aa; font-size: 8px; letter-spacing: 1px; }
h2 { margin-top: 4px; color: #30343a; font-size: 16px; font-weight: 500; }

header button {
  border: 0;
  background: transparent;
  color: #a6adb5;
  font-size: 22px;
  cursor: pointer;
}

form {
  padding: 26px 24px 28px;
  display: grid;
  gap: 19px;
}

label {
  display: grid;
  gap: 7px;
  color: #353a40;
  font-size: 10px;
}

input {
  height: 40px;
  padding: 0 10px;
  border: 0;
  border-bottom: 1px solid #d6dbe0;
  outline: none;
  background: #fff;
  color: #33383e;
  font-size: 11px;
}

input:focus { border-bottom-color: #28a7f5; }

.accent {
  height: 43px;
  margin-top: 4px;
  border: 0;
  border-radius: 4px;
  background: #28a7f5;
  color: #fff;
  font-size: 11px;
  cursor: pointer;
}
</style>
