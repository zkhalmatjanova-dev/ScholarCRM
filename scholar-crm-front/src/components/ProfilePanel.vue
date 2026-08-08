<script setup>
import zamiraDoctorant from '../assets/icons/zamira_doktorant.png'

const emit = defineEmits(['close'])
</script>

<template>
  <aside class="dark-panel profile-panel">
    <button
      type="button"
      class="close-button profile-close"
      @click="emit('close')"
    >
      ×
    </button>

    <img
      :src="zamiraDoctorant"
      alt="Zamirakhon Khalmatjanova"
      class="owner-photo"
    />

    <h2>Zamirakhon Khalmatjanova</h2>
    <p class="profile-role">Doctoral Researcher</p>

    <div class="profile-divider"></div>

    <dl>
      <div>
        <dt>Role</dt>
        <dd>ScholarCRM Owner / Researcher</dd>
      </div>
      <div>
        <dt>Research area</dt>
        <dd>Turkic Studies · Chagatai · Alisher Navoi</dd>
      </div>
      <div>
        <dt>Workspace</dt>
        <dd>Academic relationships, universities, professors, collaboration and outreach</dd>
      </div>
    </dl>
  </aside>
</template>
