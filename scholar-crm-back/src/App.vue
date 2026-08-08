<script setup>
import { RouterLink, RouterView } from 'vue-router'
</script>

<template>
  <div class="app-shell">

    <aside class="sidebar">

      <div class="brand">
        SC
      </div>

      <nav class="sidebar-nav">

        <RouterLink to="/" class="nav-item">
          Dashboard
        </RouterLink>

        <RouterLink to="/professors" class="nav-item">
          Professors
        </RouterLink>

        <RouterLink to="/universities" class="nav-item">
          Universities
        </RouterLink>

      </nav>

    </aside>

    <main class="workspace">
      <RouterView />
    </main>

  </div>
</template>