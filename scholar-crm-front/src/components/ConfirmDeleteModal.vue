<script setup>
defineProps({
  title: { type: String, default: 'Delete item?' },
  message: { type: String, default: 'This action cannot be undone.' },
})
defineEmits(['close', 'confirm'])
</script>

<template>
  <div class="overlay">
    <section class="modal">
      <h3>{{ title }}</h3>
      <p>{{ message }}</p>
      <div class="actions">
        <button type="button" class="secondary" @click="$emit('close')">Cancel</button>
        <button type="button" class="danger" @click="$emit('confirm')">Delete</button>
      </div>
    </section>
  </div>
</template>

<style scoped>
.overlay {
  position: fixed;
  inset: 0;
  z-index: 1500;
  display: grid;
  place-items: center;
  background: rgba(0,0,0,.56);
}

.modal {
  width: min(340px, calc(100vw - 32px));
  padding: 28px;
  border-radius: 7px;
  background: #fff;
  color: #2f343a;
  box-shadow: 0 18px 50px rgba(0,0,0,.32);
}

h3 { font-size: 16px; font-weight: 600; }
p { margin-top: 10px; color: #7d858e; font-size: 11px; line-height: 1.5; }

.actions {
  margin-top: 24px;
  display: flex;
  justify-content: flex-end;
  gap: 9px;
}

button {
  padding: 9px 14px;
  border-radius: 5px;
  font-size: 10px;
  cursor: pointer;
}

.secondary { border: 1px solid #d9dde2; background: #fff; color: #606872; }
.danger { border: 0; background: #e25353; color: #fff; }
</style>
