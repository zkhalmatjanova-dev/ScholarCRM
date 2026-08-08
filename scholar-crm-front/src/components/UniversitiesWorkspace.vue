<script setup>
import { computed, ref } from 'vue'
import ColumnSearchBar from './ColumnSearchBar.vue'
import RowActions from './RowActions.vue'

// University logos are loaded from the EXISTING src/assets/logo folder.
// File names are not renamed and the extension may be png/jpg/jpeg/webp.
const logoFiles = import.meta.glob('../assets/logo/*', {
  eager: true,
  import: 'default',
})

function logoByFileStem(stem) {
  const match = Object.entries(logoFiles).find(([path]) => {
    const filename = path.split('/').pop() || ''
    const fileStem = filename.replace(/\.[^.]+$/, '')
    return fileStem === stem
  })

  return match?.[1] || ''
}

const universityLogos = {
  'International Islamic Academy of Uzbekistan': logoByFileStem('IIAU_logo'),
  'İstanbul Üniversitesi': logoByFileStem('IU_logo'),
  'Nazarbayev University': logoByFileStem('NU_logo'),
  'University of Washington': logoByFileStem('WU_logo'),
}

function universityLogo(university) {
  return university?.image || universityLogos[university?.name] || ''
}

const props = defineProps({
  universities: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['add', 'edit', 'delete'])

const nameSearch = ref('')
const countrySearch = ref('')
const citySearch = ref('')
const typeSearch = ref('')
const activitySearch = ref('')

const normal = (value) => String(value ?? '').toLowerCase()

function activityLabel(value) {
  if (!value) return '—'

  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return '—'

  const minutes = Math.floor((Date.now() - date.getTime()) / 60000)

  if (minutes >= 0 && minutes < 60) {
    return minutes <= 1 ? '1 min ago' : `${minutes} min ago`
  }

  const hours = Math.floor(minutes / 60)
  if (hours >= 0 && hours < 24) {
    return hours === 1 ? '1 hour ago' : `${hours} hours ago`
  }

  return new Intl.DateTimeFormat('en', {
    month: 'short',
    day: 'numeric',
    year: 'numeric',
  }).format(date)
}

function initials(name) {
  const words = String(name ?? '')
    .trim()
    .split(/\s+/)
    .filter(Boolean)

  if (!words.length) return 'U'

  if (words.length === 1) {
    return words[0].slice(0, 2).toUpperCase()
  }

  return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase()
}

const filtered = computed(() =>
  props.universities.filter(
    (university) =>
      normal(university.name).includes(normal(nameSearch.value)) &&
      normal(university.country).includes(normal(countrySearch.value)) &&
      normal(university.city).includes(normal(citySearch.value)) &&
      normal(university.type).includes(normal(typeSearch.value)) &&
      normal(activityLabel(university.lastActivity)).includes(
        normal(activitySearch.value),
      ),
  ),
)
</script>

<template>
  <section class="workspace-panel light-workspace">
    <div class="crm-topbar">
      <div></div>
      <button
        class="primary-button"
        type="button"
        @click="emit('add')"
      >
        Add University
      </button>
    </div>

    <div class="workspace-content">
      <div class="filter-caption">
        Country: <strong>All</strong><span>⌄</span>
      </div>

      <div class="column-filter-grid five-filters">
        <ColumnSearchBar v-model="nameSearch" placeholder="Search university" />
        <ColumnSearchBar v-model="countrySearch" placeholder="Search country" />
        <ColumnSearchBar v-model="citySearch" placeholder="Search city" />
        <ColumnSearchBar v-model="typeSearch" placeholder="Search type" />
        <ColumnSearchBar v-model="activitySearch" placeholder="Search last activity" />
      </div>

      <div class="table-card light-table-card">
        <table class="white-table universities-table">
          <thead>
            <tr>
              <th>University</th>
              <th>Country</th>
              <th>City</th>
              <th>Type</th>
              <th>Last activity</th>
              <th></th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="university in filtered"
              :key="university.id"
            >
              <td>
                <div class="white-name-cell">
                  <img
                    v-if="universityLogo(university)"
                    :src="universityLogo(university)"
                    :alt="`${university.name} logo`"
                    class="university-logo-avatar"
                  />

                  <span
                    v-else
                    class="avatar-fallback"
                    :title="university.name"
                  >
                    {{ initials(university.name) }}
                  </span>

                  <strong>{{ university.name }}</strong>
                </div>
              </td>

              <td>{{ university.country || '—' }}</td>
              <td>{{ university.city || '—' }}</td>
              <td>{{ university.type || '—' }}</td>
              <td>{{ activityLabel(university.lastActivity) }}</td>

              <td>
                <RowActions
                  @edit="emit('edit', university)"
                  @delete="emit('delete', university)"
                />
              </td>
            </tr>

            <tr v-if="!filtered.length">
              <td colspan="6" class="empty-table-state">
                No universities found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>


<style scoped>
.university-logo-avatar {
  width: 40px;
  height: 40px;
  flex: 0 0 40px;
  border-radius: 50%;
  object-fit: contain;
  padding: 3px;
  background: #fff;
  border: 1px solid #e3e9ef;
}
</style>
