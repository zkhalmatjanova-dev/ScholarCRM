<script setup>
defineProps({
  professorCount: Number,
  universityCount: Number,
  outreachCount: Number,
})

const emit = defineEmits(['close', 'open-workspace'])
</script>

<template>
  <aside class="dark-panel dashboard-panel">
    <header class="panel-header">
      <div>
        <div class="eyebrow">DASHBOARD</div>
        <h2>Research Control</h2>
      </div>

      <button
        type="button"
        class="close-button"
        @click="emit('close')"
      >
        ×
      </button>
    </header>

    <input
      type="search"
      class="panel-search"
      placeholder="Search..."
    />

    <section class="panel-section">
      <div class="section-title">QUICK ACCESS</div>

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

    <section class="panel-section">
      <div class="section-title">OVERVIEW</div>

      <div class="metric">
        <span>Professors</span>
        <strong>{{ professorCount }}</strong>
      </div>
      <div class="metric">
        <span>Universities</span>
        <strong>{{ universityCount }}</strong>
      </div>
      <div class="metric">
        <span>Outreach</span>
        <strong>{{ outreachCount }}</strong>
      </div>
    </section>
  </aside>
</template>
