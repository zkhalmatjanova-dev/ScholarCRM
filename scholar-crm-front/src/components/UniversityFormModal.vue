<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  mode: { type: String, default: 'add' },
  university: { type: Object, default: null },
})
const emit = defineEmits(['close', 'save'])

const form = reactive({
  name: '',
  country: '',
  city: '',
  type: '',
  website: '',
  note: '',
})

watch(
  () => props.university,
  (u) => Object.assign(form, {
    name: u?.name ?? '',
    country: u?.country ?? '',
    city: u?.city ?? '',
    type: u?.type ?? '',
    website: u?.website ?? '',
    note: u?.note ?? '',
  }),
  { immediate: true, deep: true },
)

function submit() {
  emit('save', { ...(props.university ?? {}), ...form })
}
</script>

<template>
  <div class="overlay">
    <section class="modal">
      <header>
        <div>
          <div class="eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add University' : 'Edit University' }}</h2>
        </div>
        <button type="button" @click="emit('close')">×</button>
      </header>

      <form @submit.prevent="submit">
        <label>Name*<input v-model="form.name" required /></label>
        <label>Country*<input v-model="form.country" required /></label>
        <label>City*<input v-model="form.city" required /></label>
        <label>Type<input v-model="form.type" /></label>
        <label>Website<input v-model="form.website" type="url" /></label>
        <label>Note<textarea v-model="form.note" rows="3"></textarea></label>

        <button class="accent" type="submit">
          {{ mode === 'add' ? 'Add University' : 'Save Changes' }}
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
  width: min(420px, calc(100vw - 32px));
  max-height: calc(100vh - 48px);
  overflow: auto;
  border-radius: 6px;
  background: #fff;
  box-shadow: 0 18px 50px rgba(0,0,0,.34);
}

header {
  min-height: 72px;
  padding: 17px 22px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid #eceff2;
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
  gap: 20px;
}

label {
  display: grid;
  gap: 7px;
  color: #353a40;
  font-size: 10px;
}

input,
textarea {
  padding: 0 10px;
  border: 0;
  border-bottom: 1px solid #d6dbe0;
  outline: none;
  color: #33383e;
  font-size: 11px;
}

input { height: 40px; }
textarea { padding-top: 10px; resize: vertical; }

input:focus,
textarea:focus { border-bottom-color: #28a7f5; }

.accent {
  height: 43px;
  border: 0;
  border-radius: 4px;
  background: #28a7f5;
  color: #fff;
  font-size: 11px;
  cursor: pointer;
}
</style>
