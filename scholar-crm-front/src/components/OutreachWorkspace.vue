<script setup>
import { computed, ref } from 'vue'
import ColumnSearchBar from './ColumnSearchBar.vue'
import RowActions from './RowActions.vue'

import profCoruk from '../assets/icons/prof_coruk.png'
import profMawkanuli from '../assets/icons/prof_mawkanuli.png'
import profErkinov from '../assets/icons/prof_erkinov.png'
import profSchamiloglu from '../assets/icons/prof_schamiloglu.png'

const props = defineProps({
  outreach: {
    type: Array,
    required: true,
  },
})

const emit = defineEmits(['add', 'edit', 'delete'])

const professorSearch = ref('')
const universitySearch = ref('')
const statusSearch = ref('')
const actionSearch = ref('')
const activitySearch = ref('')

const normal = (value) => String(value ?? '').toLowerCase()

const professorImages = {
  'Prof. Dr. Ali Şükrü Çoruk': profCoruk,
  'Dr. Talant Mawkanuli': profMawkanuli,
  'Prof. Aftandil Erkinov': profErkinov,
  'Prof. Uli Schamiloglu': profSchamiloglu,
}

function professorImage(name) {
  return professorImages[name] || ''
}

function initials(name) {
  const cleaned = String(name ?? '')
    .replace(/\b(Prof|Dr)\.?\b/gi, '')
    .trim()

  const words = cleaned.split(/\s+/).filter(Boolean)

  if (!words.length) return 'P'

  if (words.length === 1) {
    return words[0].slice(0, 2).toUpperCase()
  }

  return `${words[0][0]}${words[words.length - 1][0]}`.toUpperCase()
}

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

const filtered = computed(() =>
  props.outreach.filter(
    (item) =>
      normal(item.professor).includes(normal(professorSearch.value)) &&
      normal(item.university).includes(normal(universitySearch.value)) &&
      normal(`${item.status ?? ''} ${item.channel ?? ''}`).includes(
        normal(statusSearch.value),
      ) &&
      normal(`${item.nextAction ?? ''} ${item.note ?? ''}`).includes(
        normal(actionSearch.value),
      ) &&
      normal(activityLabel(item.lastActivity)).includes(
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
        Add Outreach
      </button>
    </div>

    <div class="workspace-content">
      <div class="filter-caption">
        Status: <strong>All</strong><span>⌄</span>
      </div>

      <div class="column-filter-grid five-filters">
        <ColumnSearchBar v-model="professorSearch" placeholder="Search professor" />
        <ColumnSearchBar v-model="universitySearch" placeholder="Search university" />
        <ColumnSearchBar v-model="statusSearch" placeholder="Search status" />
        <ColumnSearchBar v-model="actionSearch" placeholder="Search next action" />
        <ColumnSearchBar v-model="activitySearch" placeholder="Search last activity" />
      </div>

      <div class="table-card light-table-card">
        <table class="white-table outreach-table">
          <thead>
            <tr>
              <th>Professor</th>
              <th>University</th>
              <th>Status</th>
              <th>Next action</th>
              <th>Last activity</th>
              <th></th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="item in filtered"
              :key="item.id"
            >
              <td>
                <div class="white-name-cell">
                  <img
                    v-if="professorImage(item.professor)"
                    :src="professorImage(item.professor)"
                    :alt="item.professor"
                  />

                  <span
                    v-else
                    class="avatar-fallback"
                    :title="item.professor"
                  >
                    {{ initials(item.professor) }}
                  </span>

                  <strong>{{ item.professor }}</strong>
                </div>
              </td>

              <td>{{ item.university || '—' }}</td>
              <td>{{ item.status || '—' }}</td>
              <td>{{ item.nextAction || '—' }}</td>
              <td>{{ activityLabel(item.lastActivity) }}</td>

              <td>
                <RowActions
                  @edit="emit('edit', item)"
                  @delete="emit('delete', item)"
                />
              </td>
            </tr>

            <tr v-if="!filtered.length">
              <td colspan="6" class="empty-table-state">
                No outreach records found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
