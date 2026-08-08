<script setup>
import { ref } from 'vue'

import SidebarRail from './components/SidebarRail.vue'
import WhiteSidebar from './components/WhiteSidebar.vue'
import DashboardPanel from './components/DashboardPanel.vue'
import ProfilePanel from './components/ProfilePanel.vue'
import MorePanel from './components/MorePanel.vue'
import ProfessorsWorkspace from './components/ProfessorsWorkspace.vue'
import UniversitiesWorkspace from './components/UniversitiesWorkspace.vue'
import OutreachWorkspace from './components/OutreachWorkspace.vue'
import SettingsWorkspace from './components/SettingsWorkspace.vue'
import ProfessorModal from './components/ProfessorModal.vue'
import UniversityModal from './components/UniversityModal.vue'
import OutreachModal from './components/OutreachModal.vue'
import DeleteConfirmModal from './components/DeleteConfirmModal.vue'
import SuccessToast from './components/SuccessToast.vue'

import { professorSeed, universitySeed, outreachSeed } from './data/scholarData'

const screen = ref('home')
const homePanel = ref('')
const activeRail = ref('')

const professors = ref(professorSeed.map((item) => ({ ...item })))
const universities = ref(universitySeed.map((item) => ({ ...item })))
const outreach = ref(outreachSeed.map((item) => ({ ...item })))

const selectedProfessor = ref(null)
const selectedUniversity = ref(null)
const selectedOutreach = ref(null)
const modal = ref('')
const toast = ref('')

function nowIso() {
  return new Date().toISOString()
}

function showToast(message) {
  toast.value = message
  window.setTimeout(() => {
    toast.value = ''
  }, 1900)
}

function navigate(name) {
  screen.value = name
  homePanel.value = ''

  if (name === 'professors') activeRail.value = 'professors'
  else if (name === 'outreach') activeRail.value = 'outreach'
  else if (name === 'settings') activeRail.value = 'settings'
  else activeRail.value = ''
}

function goHome() {
  screen.value = 'home'
  homePanel.value = ''
  activeRail.value = ''
}

function toggleHomePanel(name) {
  screen.value = 'home'
  homePanel.value = homePanel.value === name ? '' : name
}

function selectRail(item) {
  if (item === 'owner') {
    activeRail.value = ''
    toggleHomePanel('profile')
    return
  }

  if (item === 'home') {
    activeRail.value = 'home'
    toggleHomePanel('dashboard')
    return
  }

  if (item === 'professors') {
    navigate('professors')
    return
  }

  if (item === 'outreach') {
    navigate('outreach')
    return
  }

  if (item === 'settings') {
    navigate('settings')
    return
  }

  if (item === 'more') {
    activeRail.value = 'more'
    toggleHomePanel('more')
  }
}

function openProfessorAdd() {
  selectedProfessor.value = null
  modal.value = 'professor-add'
}

function openProfessorEdit(item) {
  selectedProfessor.value = item
  modal.value = 'professor-edit'
}

function saveProfessor(payload) {
  const activity = nowIso()

  if (modal.value === 'professor-add') {
    professors.value.unshift({
      ...payload,
      id: `prof-${Date.now()}`,
      image: null,
      interests: [],
      lastActivity: activity,
    })
    showToast('Professor added successfully')
  } else {
    const i = professors.value.findIndex((x) => x.id === payload.id)
    if (i !== -1) {
      professors.value[i] = {
        ...professors.value[i],
        ...payload,
        lastActivity: activity,
      }
    }
    showToast('Professor information updated')
  }

  modal.value = ''
  selectedProfessor.value = null
}

function askProfessorDelete(item) {
  selectedProfessor.value = item
  modal.value = 'professor-delete'
}

function deleteProfessor() {
  professors.value = professors.value.filter(
    (x) => x.id !== selectedProfessor.value?.id,
  )
  modal.value = ''
  selectedProfessor.value = null
  showToast('Professor deleted')
}

function openUniversityAdd() {
  selectedUniversity.value = null
  modal.value = 'university-add'
}

function openUniversityEdit(item) {
  selectedUniversity.value = item
  modal.value = 'university-edit'
}

function saveUniversity(payload) {
  const activity = nowIso()

  if (modal.value === 'university-add') {
    universities.value.unshift({
      ...payload,
      id: `uni-${Date.now()}`,
      lastActivity: activity,
    })
    showToast('University added successfully')
  } else {
    const i = universities.value.findIndex((x) => x.id === payload.id)
    if (i !== -1) {
      universities.value[i] = {
        ...universities.value[i],
        ...payload,
        lastActivity: activity,
      }
    }
    showToast('University information updated')
  }

  modal.value = ''
  selectedUniversity.value = null
}

function askUniversityDelete(item) {
  selectedUniversity.value = item
  modal.value = 'university-delete'
}

function deleteUniversity() {
  universities.value = universities.value.filter(
    (x) => x.id !== selectedUniversity.value?.id,
  )
  modal.value = ''
  selectedUniversity.value = null
  showToast('University deleted')
}

function openOutreachAdd() {
  selectedOutreach.value = null
  modal.value = 'outreach-add'
}

function openOutreachEdit(item) {
  selectedOutreach.value = item
  modal.value = 'outreach-edit'
}

function saveOutreach(payload) {
  const activity = nowIso()

  if (modal.value === 'outreach-add') {
    outreach.value.unshift({
      ...payload,
      id: `outreach-${Date.now()}`,
      lastActivity: activity,
    })
    showToast('Outreach record added')
  } else {
    const i = outreach.value.findIndex((x) => x.id === payload.id)
    if (i !== -1) {
      outreach.value[i] = {
        ...outreach.value[i],
        ...payload,
        lastActivity: activity,
      }
    }
    showToast('Outreach record updated')
  }

  modal.value = ''
  selectedOutreach.value = null
}

function askOutreachDelete(item) {
  selectedOutreach.value = item
  modal.value = 'outreach-delete'
}

function deleteOutreach() {
  outreach.value = outreach.value.filter(
    (x) => x.id !== selectedOutreach.value?.id,
  )
  modal.value = ''
  selectedOutreach.value = null
  showToast('Outreach record deleted')
}
</script>

<template>
  <!-- BLACK HOME ONLY -->
  <main v-if="screen === 'home'" class="home-shell">
    <section class="home-side home-left">
      <Transition name="drawer-left">
        <DashboardPanel
          v-if="homePanel === 'dashboard'"
          :professor-count="professors.length"
          :university-count="universities.length"
          :outreach-count="outreach.length"
          @close="homePanel = ''"
          @open-workspace="navigate"
        />
      </Transition>

      <Transition name="drawer-left">
        <ProfilePanel
          v-if="homePanel === 'profile'"
          @close="homePanel = ''"
        />
      </Transition>

      <Transition name="drawer-left">
        <MorePanel
          v-if="homePanel === 'more'"
          @close="homePanel = ''"
          @open-workspace="navigate"
        />
      </Transition>
    </section>

    <SidebarRail
      :active-item="activeRail"
      @select="selectRail"
    />

    <section class="home-side home-right"></section>
  </main>

  <!-- ALL WORK PAGES ARE WHITE -->
  <main v-else class="crm-shell">
    <WhiteSidebar
      :active="screen"
      @navigate="navigate"
      @home="goHome"
      @profile="selectRail('owner')"
    />

    <section class="crm-main">
      <ProfessorsWorkspace
        v-if="screen === 'professors'"
        :professors="professors"
        @add="openProfessorAdd"
        @edit="openProfessorEdit"
        @delete="askProfessorDelete"
      />

      <UniversitiesWorkspace
        v-else-if="screen === 'universities'"
        :universities="universities"
        @add="openUniversityAdd"
        @edit="openUniversityEdit"
        @delete="askUniversityDelete"
      />

      <OutreachWorkspace
        v-else-if="screen === 'outreach'"
        :outreach="outreach"
        @add="openOutreachAdd"
        @edit="openOutreachEdit"
        @delete="askOutreachDelete"
      />

      <SettingsWorkspace
        v-else-if="screen === 'settings'"
      />
    </section>
  </main>

  <!-- CENTERED ADD / EDIT WINDOWS -->
  <ProfessorModal
    v-if="modal === 'professor-add' || modal === 'professor-edit'"
    :mode="modal === 'professor-add' ? 'add' : 'edit'"
    :professor="selectedProfessor"
    @close="modal = ''; selectedProfessor = null"
    @save="saveProfessor"
  />

  <UniversityModal
    v-if="modal === 'university-add' || modal === 'university-edit'"
    :mode="modal === 'university-add' ? 'add' : 'edit'"
    :university="selectedUniversity"
    @close="modal = ''; selectedUniversity = null"
    @save="saveUniversity"
  />

  <OutreachModal
    v-if="modal === 'outreach-add' || modal === 'outreach-edit'"
    :mode="modal === 'outreach-add' ? 'add' : 'edit'"
    :outreach-item="selectedOutreach"
    :professors="professors"
    :universities="universities"
    @close="modal = ''; selectedOutreach = null"
    @save="saveOutreach"
  />

  <!-- FIGMA TOP CONFIRMATION STRIP -->
  <DeleteConfirmModal
    v-if="modal === 'professor-delete'"
    title="Are you sure you want to delete this?"
    @cancel="modal = ''; selectedProfessor = null"
    @confirm="deleteProfessor"
  />

  <DeleteConfirmModal
    v-if="modal === 'university-delete'"
    title="Are you sure you want to delete this?"
    @cancel="modal = ''; selectedUniversity = null"
    @confirm="deleteUniversity"
  />

  <DeleteConfirmModal
    v-if="modal === 'outreach-delete'"
    title="Are you sure you want to delete this?"
    @cancel="modal = ''; selectedOutreach = null"
    @confirm="deleteOutreach"
  />

  <SuccessToast
    v-if="toast"
    :message="toast"
  />
</template>
