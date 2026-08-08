import { createRouter, createWebHistory } from 'vue-router'
import DashboardView from '../views/DashboardView.vue'
import ProfessorsView from '../views/ProfessorsView.vue'
import UniversitiesView from '../views/UniversitiesView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'dashboard',
      component: DashboardView,
    },
    {
      path: '/professors',
      name: 'professors',
      component: ProfessorsView,
    },
    {
      path: '/universities',
      name: 'universities',
      component: UniversitiesView,
    },
  ],
})

export default router