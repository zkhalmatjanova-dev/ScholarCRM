<script setup>
const emit = defineEmits(['close', 'open-workspace'])
</script>

<template>
  <aside class="dark-panel more-panel">
    <header class="panel-header">
      <div>
        <div class="eyebrow">MORE</div>
        <h2>ScholarCRM</h2>
      </div>

      <button
        type="button"
        class="close-button"
        @click="emit('close')"
      >
        ×
      </button>
    </header>

    <section class="panel-section">
      <button class="panel-link" @click="emit('open-workspace', 'professors')">
        Professors
      </button>
      <button class="panel-link" @click="emit('open-workspace', 'universities')">
        Universities
      </button>
      <button class="panel-link" @click="emit('open-workspace', 'outreach')">
        Outreach
      </button>
    </section>
  </aside>
</template>
