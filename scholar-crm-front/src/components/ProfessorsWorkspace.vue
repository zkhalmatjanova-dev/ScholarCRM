<script setup>
import { computed, ref } from 'vue'
import ColumnSearchBar from './ColumnSearchBar.vue'
import RowActions from './RowActions.vue'

const props = defineProps({ professors: { type: Array, required: true } })
const emit = defineEmits(['add','edit','delete'])

const nameSearch=ref(''); const emailSearch=ref(''); const universitySearch=ref(''); const fieldSearch=ref(''); const activitySearch=ref('')
const normal=v=>String(v??'').toLowerCase()
function activityLabel(value){ if(!value)return '—'; const d=new Date(value); if(Number.isNaN(d.getTime()))return '—'; return new Intl.DateTimeFormat('en',{month:'short',day:'numeric',year:'numeric'}).format(d) }
const filtered=computed(()=>props.professors.filter(p=>
  normal(p.name).includes(normal(nameSearch.value)) && normal(p.email).includes(normal(emailSearch.value)) &&
  normal(p.university).includes(normal(universitySearch.value)) && normal(`${p.specialty??''} ${p.department??''}`).includes(normal(fieldSearch.value)) &&
  normal(activityLabel(p.lastActivity)).includes(normal(activitySearch.value))
))
</script>

<template>
  <section class="workspace-panel light-workspace">
    <div class="crm-topbar">
      <div></div>
      <button class="primary-button" type="button" @click="emit('add')">Add Professor</button>
    </div>

    <div class="workspace-content">
      <div class="filter-caption">University: <strong>All</strong><span>⌄</span></div>
      <div class="column-filter-grid five-filters">
        <ColumnSearchBar v-model="nameSearch" placeholder="Search professor" />
        <ColumnSearchBar v-model="emailSearch" placeholder="Search email" />
        <ColumnSearchBar v-model="universitySearch" placeholder="Search university" />
        <ColumnSearchBar v-model="fieldSearch" placeholder="Search research field" />
        <ColumnSearchBar v-model="activitySearch" placeholder="Search last activity" />
      </div>

      <div class="table-card light-table-card">
        <table class="white-table professors-table">
          <thead><tr><th>Professor</th><th>Email</th><th>University</th><th>Research field</th><th>Last activity</th><th></th></tr></thead>
          <tbody>
            <tr v-for="professor in filtered" :key="professor.id">
              <td>
                <div class="white-name-cell">
                  <img v-if="professor.image" :src="professor.image" :alt="professor.name" />
                  <span class="avatar-fallback" v-else>{{ professor.name?.charAt(0) }}</span>
                  <strong>{{ professor.name }}</strong>
                </div>
              </td>
              <td>{{ professor.email || '—' }}</td>
              <td>{{ professor.university || '—' }}</td>
              <td>{{ professor.specialty || '—' }}</td>
              <td>{{ activityLabel(professor.lastActivity) }}</td>
              <td><RowActions @edit="emit('edit',professor)" @delete="emit('delete',professor)" /></td>
            </tr>
            <tr v-if="!filtered.length"><td colspan="6" class="empty-table-state">No professors found.</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
