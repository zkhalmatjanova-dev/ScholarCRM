<script setup>
import { computed, ref, watch } from 'vue'

const props = defineProps({
  image: { type: String, default: '' },
  label: { type: String, default: '' },
})

const imageFailed = ref(false)

watch(
  () => props.image,
  () => {
    imageFailed.value = false
  },
)

const initials = computed(() => {
  const clean = String(props.label || '')
    .replace(/Prof\.?/gi, '')
    .replace(/Dr\.?/gi, '')
    .trim()

  if (!clean) return '•'

  const parts = clean.split(/\s+/).filter(Boolean)
  if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase()

  return `${parts[0][0] || ''}${parts[parts.length - 1][0] || ''}`.toUpperCase()
})
</script>

<template>
  <span class="avatar-cell" aria-hidden="true">
    <img
      v-if="image && !imageFailed"
      :src="image"
      :alt="label"
      @error="imageFailed = true"
    />
    <span v-else class="avatar-initials">{{ initials }}</span>
  </span>
</template>

<style scoped>
.avatar-cell {
  width: 34px;
  height: 34px;
  flex: 0 0 34px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  border-radius: 50%;
  background: #edf3f8;
  box-shadow: inset 0 0 0 1px rgba(151, 170, 190, 0.18);
}

.avatar-cell img {
  width: 100%;
  height: 100%;
  display: block;
  object-fit: cover;
}

.avatar-initials {
  color: #6f89a6;
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.02em;
}
</style>
