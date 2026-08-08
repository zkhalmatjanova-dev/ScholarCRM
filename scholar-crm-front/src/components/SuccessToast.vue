<script setup>
defineProps({
  message: {
    type: String,
    required: true,
  },
})
</script>

<template>
  <div class="toast">
    <span class="toast-check">✓</span>
    <span>{{ message }}</span>
  </div>
</template>
