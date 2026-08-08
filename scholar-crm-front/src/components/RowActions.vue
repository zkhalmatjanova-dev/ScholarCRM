<script setup>
const emit = defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="row-action-buttons">
    <button
      type="button"
      class="icon-action edit-action"
      aria-label="Edit"
      title="Edit"
      @click.stop="emit('edit')"
    >
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M4 20h4l11-11-4-4L4 16v4Z" />
        <path d="m13.5 6.5 4 4" />
      </svg>
    </button>

    <button
      type="button"
      class="icon-action delete-action"
      aria-label="Delete"
      title="Delete"
      @click.stop="emit('delete')"
    >
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <path d="M5 7h14" />
        <path d="M9 7V4h6v3" />
        <path d="M7 7l1 13h8l1-13" />
        <path d="M10 10v6M14 10v6" />
      </svg>
    </button>
  </div>
</template>
