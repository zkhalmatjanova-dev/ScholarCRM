<script setup>
defineProps({
  professor: {
    type: Object,
    required: true,
  },
})

const emit = defineEmits(['close'])
</script>

<template>
  <aside class="details-panel">
    <header class="details-header">
      <div>
        <div class="eyebrow">ACADEMIC PROFILE</div>
        <h2>{{ professor.name }}</h2>
      </div>

      <button type="button" class="close-button" @click="emit('close')">×</button>
    </header>

    <img
      v-if="professor.image"
      :src="professor.image"
      :alt="professor.name"
      class="details-photo"
    />

    <dl class="details-meta">
      <div>
        <dt>Position</dt>
        <dd>{{ professor.position || '—' }}</dd>
      </div>
      <div>
        <dt>University</dt>
        <dd>{{ professor.university }}</dd>
      </div>
      <div>
        <dt>Department</dt>
        <dd>{{ professor.department || '—' }}</dd>
      </div>
      <div>
        <dt>Office</dt>
        <dd>{{ professor.office || '—' }}</dd>
      </div>
      <div>
        <dt>Email</dt>
        <dd>{{ professor.email || '—' }}</dd>
      </div>
      <div v-if="professor.verifiedEmailDomain">
        <dt>Verified email domain</dt>
        <dd>{{ professor.verifiedEmailDomain }}</dd>
      </div>
    </dl>

    <section class="research-focus">
      <h3>Research focus</h3>
      <p>{{ professor.specialty }}</p>
      <ul>
        <li v-for="interest in professor.interests || []" :key="interest">
          {{ interest }}
        </li>
      </ul>
    </section>

    <section
      v-if="professor.selectedPublications?.length"
      class="selected-publications"
    >
      <h3>Selected publications</h3>

      <ol>
        <li
          v-for="publication in professor.selectedPublications"
          :key="`${publication.title}-${publication.year}`"
        >
          <span>{{ publication.title }}</span>
          <small>
            {{ publication.year || 'n.d.' }}
            <template v-if="publication.citations !== undefined">
              · {{ publication.citations }} citations
            </template>
          </small>
        </li>
      </ol>
    </section>

    <div class="profile-links">
      <a
        v-if="professor.source"
        :href="professor.source"
        target="_blank"
        rel="noreferrer"
        class="official-link"
      >
        Official academic source ↗
      </a>

      <a
        v-if="professor.scholarUrl"
        :href="professor.scholarUrl"
        target="_blank"
        rel="noreferrer"
        class="official-link"
      >
        Google Scholar ↗
      </a>
    </div>
  </aside>
</template>

<style scoped>
.selected-publications {
  margin-top: 18px;
}

.selected-publications h3 {
  margin: 0 0 10px;
}

.selected-publications ol {
  margin: 0;
  padding-left: 20px;
}

.selected-publications li {
  margin-bottom: 10px;
}

.selected-publications li span,
.selected-publications li small {
  display: block;
}

.selected-publications li small {
  margin-top: 2px;
  color: #7d8da3;
  font-size: 11px;
}

.profile-links {
  display: grid;
  gap: 8px;
  margin-top: 16px;
}
</style>
