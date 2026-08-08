<script setup>
defineProps({
  modelValue: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: 'Search',
  },
})

const emit = defineEmits(['update:modelValue'])
</script>

<template>
  <label class="column-search">
    <svg class="column-search-icon" viewBox="0 0 24 24" aria-hidden="true">
      <circle cx="10.5" cy="10.5" r="5.5" />
      <path d="m15 15 4.5 4.5" />
    </svg>

    <input
      :value="modelValue"
      type="search"
      :placeholder="placeholder"
      @input="emit('update:modelValue', $event.target.value)"
    />
  </label>
</template>
