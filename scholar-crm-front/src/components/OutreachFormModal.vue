<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  mode: { type: String, default: 'add' },
  item: { type: Object, default: null },
})
const emit = defineEmits(['close', 'save'])

const form = reactive({
  professor: '',
  university: '',
  status: 'Research',
  channel: 'Email',
  nextAction: '',
  note: '',
})

watch(
  () => props.item,
  (item) => Object.assign(form, {
    professor: item?.professor ?? '',
    university: item?.university ?? '',
    status: item?.status ?? 'Research',
    channel: item?.channel ?? 'Email',
    nextAction: item?.nextAction ?? '',
    note: item?.note ?? '',
  }),
  { immediate: true, deep: true },
)

function submit() {
  emit('save', { ...(props.item ?? {}), ...form })
}
</script>

<template>
  <div class="overlay">
    <section class="modal">
      <header>
        <div>
          <div class="eyebrow">{{ mode === 'add' ? 'ADD' : 'EDIT' }}</div>
          <h2>{{ mode === 'add' ? 'Add Outreach Record' : 'Edit Outreach Record' }}</h2>
        </div>
        <button type="button" @click="emit('close')">×</button>
      </header>

      <form @submit.prevent="submit">
        <label>Professor*<input v-model="form.professor" required /></label>
        <label>University*<input v-model="form.university" required /></label>
        <label>Status
          <select v-model="form.status">
            <option>Priority</option>
            <option>Research</option>
            <option>Contacted</option>
            <option>Waiting</option>
            <option>Completed</option>
          </select>
        </label>
        <label>Channel<input v-model="form.channel" /></label>
        <label>Next action<input v-model="form.nextAction" /></label>
        <label>Note<textarea v-model="form.note" rows="4"></textarea></label>
        <button class="accent" type="submit">
          {{ mode === 'add' ? 'Add Record' : 'Save Changes' }}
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

form { padding: 26px 24px 28px; display: grid; gap: 20px; }
label { display: grid; gap: 7px; color: #353a40; font-size: 10px; }

input,
select,
textarea {
  padding: 0 10px;
  border: 0;
  border-bottom: 1px solid #d6dbe0;
  outline: none;
  background: #fff;
  color: #33383e;
  font-size: 11px;
}

input,
select { height: 40px; }

textarea { padding-top: 10px; resize: vertical; }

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
