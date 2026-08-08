<script setup>
import { reactive, watch } from 'vue'

const props = defineProps({
  professor: { type: Object, required: true },
})

const emit = defineEmits(['close', 'save'])
const form = reactive({ name: '', email: '', university: '', country: '', specialty: '' })

watch(
  () => props.professor,
  (p) => Object.assign(form, {
    name: p?.name ?? '',
    email: p?.email ?? '',
    university: p?.university ?? '',
    country: p?.country ?? '',
    specialty: p?.specialty ?? '',
  }),
  { immediate: true, deep: true },
)

function submit() {
  emit('save', { ...props.professor, ...form })
}
</script>

<template>
  <div class="overlay">
    <section class="modal">
      <header>
        <h2>Edit Professor</h2>
        <button type="button" @click="emit('close')">×</button>
      </header>

      <form @submit.prevent="submit">
        <label>Name*<input v-model="form.name" required /></label>
        <label>Email<input v-model="form.email" type="email" /></label>
        <label>University*<input v-model="form.university" required /></label>
        <label>Country<input v-model="form.country" /></label>
        <label>Specialty<input v-model="form.specialty" /></label>
        <button type="submit" class="accent">Save Changes</button>
      </form>
    </section>
  </div>
</template>

<style scoped>
.overlay { position: fixed; inset: 0; z-index: 1100; display: grid; place-items: center; background: rgba(0,0,0,.58); }
.modal { width: min(380px, calc(100vw - 32px)); background: #fff; border-radius: 5px; overflow: hidden; box-shadow: 0 18px 50px rgba(0,0,0,.32); }
header { height: 62px; padding: 0 22px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #eceff2; }
header h2 { color: #30343a; font-size: 16px; font-weight: 500; }
header button { border: 0; background: transparent; color: #a6adb5; font-size: 22px; cursor: pointer; }
form { padding: 26px 24px 28px; display: flex; flex-direction: column; gap: 18px; }
label { display: flex; flex-direction: column; gap: 7px; color: #363b41; font-size: 11px; }
input { height: 39px; padding: 0 10px; border: 0; border-bottom: 1px solid #d7dce1; outline: none; color: #33383e; font-size: 11px; }
input:focus { border-bottom-color: #28a7f5; }
.accent { height: 42px; margin-top: 4px; border: 0; border-radius: 4px; background: #28a7f5; color: #fff; font-size: 11px; cursor: pointer; }
</style>
