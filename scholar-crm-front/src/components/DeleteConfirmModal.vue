<script setup>
defineProps({
  title: {
    type: String,
    default: 'Are you sure you want to delete this?',
  },
})

const emit = defineEmits(['cancel', 'confirm'])
</script>

<template>
  <div class="confirm-strip-layer">
    <section class="confirm-strip">
      <h3>{{ title }}</h3>

      <div class="confirm-strip-actions">
        <button
          type="button"
          class="confirm-yes"
          @click="emit('confirm')"
        >
          Yes
        </button>

        <button
          type="button"
          class="confirm-no"
          @click="emit('cancel')"
        >
          No
        </button>
      </div>
    </section>
  </div>
</template>
