<script setup>
import zamiraDoctorant from '../assets/icons/zamira_doktorant.png'

defineProps({
  active: {
    type: String,
    default: 'professors',
  },
})

const emit = defineEmits(['navigate', 'home', 'profile'])
</script>

<template>
  <aside class="crm-sidebar">
    <button
      type="button"
      class="crm-brand"
      @click="emit('home')"
    >
      ScholarCRM
    </button>

    <button
      type="button"
      class="crm-owner"
      @click="emit('profile')"
    >
      <img
        :src="zamiraDoctorant"
        alt="Zamirakhon Khalmatjanova"
      />

      <span>
        <strong>Zamirakhon Khalmatjanova</strong>
        <small>zamirakhon.research@gmail.com</small>
      </span>
    </button>

    <nav class="crm-menu">
      <button
        type="button"
        :class="{ active: active === 'professors' }"
        @click="emit('navigate', 'professors')"
      >
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="12" cy="8" r="3.2"/>
          <path d="M5.5 19c.7-3.5 2.9-5.2 6.5-5.2s5.8 1.7 6.5 5.2"/>
        </svg>
        <span>Professors</span>
      </button>

      <button
        type="button"
        :class="{ active: active === 'universities' }"
        @click="emit('navigate', 'universities')"
      >
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M4.5 10.5 12 4l7.5 6.5V20h-15z"/>
          <path d="M9.5 20v-6h5v6"/>
        </svg>
        <span>Universities</span>
      </button>

      <button
        type="button"
        :class="{ active: active === 'outreach' }"
        @click="emit('navigate', 'outreach')"
      >
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="8.5" cy="8" r="2.8"/>
          <path d="M3.7 18c.6-3 2.2-4.5 4.8-4.5s4.3 1.5 4.9 4.5"/>
          <path d="M15.5 6.4c2 .2 3.1 1.4 3.1 2.9 0 1.5-1.1 2.6-3 2.9"/>
          <path d="M16.5 13.8c2.2.6 3.4 2 3.7 4.2"/>
        </svg>
        <span>Outreach</span>
      </button>
    </nav>

    <div class="crm-side-divider"></div>

    <button
      type="button"
      class="crm-settings-link"
      :class="{ active: active === 'settings' }"
      @click="emit('navigate', 'settings')"
    >
      <svg
        class="settings-dots-icon"
        viewBox="0 0 24 24"
        aria-hidden="true"
      >
        <circle cx="5" cy="12" r="1.5"/>
        <circle cx="12" cy="12" r="1.5"/>
        <circle cx="19" cy="12" r="1.5"/>
      </svg>

      <span>Settings</span>
    </button>
  </aside>
</template>

<style scoped>
.settings-dots-icon {
  width: 20px;
  height: 20px;
  flex: 0 0 20px;
  fill: #c8d8e9;
  stroke: none;
}

.crm-settings-link.active .settings-dots-icon,
.crm-settings-link:hover .settings-dots-icon {
  fill: #109cf1;
}
</style>
