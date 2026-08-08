<script setup>
import zamiraDoctorant from '../assets/icons/zamira_doktorant.png'

defineProps({
  activeItem: {
    type: String,
    default: '',
  },
})

const emit = defineEmits(['select'])
</script>

<template>
  <aside class="sidebar-rail">
    <div class="brand">Inc</div>

    <!-- Portrait = owner/profile card on the black HOME screen -->
    <button
      type="button"
      class="owner-avatar-button"
      aria-label="Open owner profile"
      @click="emit('select', 'owner')"
    >
      <img
        :src="zamiraDoctorant"
        alt="Zamirakhon Khalmatjanova"
      />
    </button>

    <nav class="main-nav">
      <!-- First work page: white Professors screen -->
      <button
        type="button"
        class="nav-button"
        :class="{ active: activeItem === 'professors' }"
        aria-label="Professors"
        @click="emit('select', 'professors')"
      >
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="8" r="3.4" />
          <path d="M5.5 19c.8-3.6 3-5.4 6.5-5.4s5.7 1.8 6.5 5.4" />
        </svg>
      </button>

      <!-- Dashboard stays a drawer on the black HOME screen -->
      <button
        type="button"
        class="nav-button"
        :class="{ active: activeItem === 'home' }"
        aria-label="Dashboard"
        @click="emit('select', 'home')"
      >
        <svg viewBox="0 0 24 24">
          <path d="M4.7 10.4 12 4.2l7.3 6.2V20h-5.1v-5.2H9.8V20H4.7z" />
        </svg>
      </button>

      <!-- White Outreach screen -->
      <button
        type="button"
        class="nav-button"
        :class="{ active: activeItem === 'outreach' }"
        aria-label="Outreach"
        @click="emit('select', 'outreach')"
      >
        <svg viewBox="0 0 24 24">
          <circle cx="8.7" cy="8.2" r="3" />
          <path d="M3.6 18c.5-3.1 2.3-4.7 5.1-4.7s4.7 1.6 5.2 4.7" />
          <path d="M16 6.2c1.9.2 3 1.5 3 3s-1.1 2.7-3 3" />
          <path d="M17 13.8c2.2.6 3.3 2 3.5 4.2" />
        </svg>
      </button>

      <!-- White Settings screen -->
      <button
        type="button"
        class="nav-button"
        :class="{ active: activeItem === 'settings' }"
        aria-label="Settings"
        @click="emit('select', 'settings')"
      >
        <svg viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="3" />
          <path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-2.8 2.8-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21h-4v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1L4.2 17l.1-.1a1.7 1.7 0 0 0 .3-1.9A1.7 1.7 0 0 0 3.1 14H3v-4h.1a1.7 1.7 0 0 0 1.5-1 1.7 1.7 0 0 0-.3-1.9L4.2 7 7 4.2l.1.1a1.7 1.7 0 0 0 1.9.3A1.7 1.7 0 0 0 10 3.1V3h4v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1L19.8 7l-.1.1a1.7 1.7 0 0 0-.3 1.9 1.7 1.7 0 0 0 1.5 1H21v4h-.1a1.7 1.7 0 0 0-1.5 1z" />
        </svg>
      </button>
    </nav>

    <div class="rail-divider"></div>

    <button
      type="button"
      class="more-button"
      :class="{ active: activeItem === 'more' }"
      aria-label="More"
      @click="emit('select', 'more')"
    >
      <span></span>
      <span></span>
      <span></span>
    </button>
  </aside>
</template>
