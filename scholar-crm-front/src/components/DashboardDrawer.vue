<script setup>
const emit = defineEmits(['close', 'navigate'])
</script>

<template>
  <aside class="drawer">
    <div class="eyebrow">DASHBOARD</div>
    <header>
      <h2>Research Control</h2>
      <button type="button" @click="emit('close')">×</button>
    </header>

    <input class="search" type="search" placeholder="Search..." />

    <section>
      <div class="section-title">QUICK ACCESS</div>
      <button type="button" @click="emit('navigate', 'professors')">Professors</button>
      <button type="button" @click="emit('navigate', 'universities')">Universities</button>
      <button type="button" @click="emit('navigate', 'outreach')">Outreach</button>
    </section>

    <section>
      <div class="section-title">OVERVIEW</div>
      <div class="metric"><span>Professors</span><strong>5</strong></div>
      <div class="metric"><span>Universities</span><strong>4</strong></div>
      <div class="metric"><span>Priority contacts</span><strong>3</strong></div>
    </section>
  </aside>
</template>

<style scoped>
.drawer {
  width: min(330px, 100%);
  height: 100vh;
  padding: 46px 24px;
  background: #111;
  color: #d8dde3;
  overflow-y: auto;
}

.eyebrow,
.section-title {
  color: #8095b1;
  font-size: 10px;
  letter-spacing: 1px;
  font-weight: 600;
}

header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  margin-top: 14px;
}

h2 {
  color: #f0f2f4;
  font-size: 29px;
  font-weight: 600;
}

header button {
  border: 0;
  background: transparent;
  color: #7f8994;
  font-size: 22px;
  cursor: pointer;
}

.search {
  width: 100%;
  height: 56px;
  margin-top: 40px;
  padding: 0 20px;
  border: 1px solid #2d3136;
  border-radius: 10px;
  outline: none;
  background: #18191b;
  color: #dce2e8;
  font-size: 12px;
}

section {
  margin-top: 45px;
}

.section-title {
  margin-bottom: 20px;
  font-size: 9px;
}

section > button {
  width: 100%;
  padding: 12px 16px;
  border: 0;
  border-radius: 6px;
  background: transparent;
  color: #d6dce2;
  text-align: left;
  font-size: 11px;
  cursor: pointer;
}

section > button:hover {
  background: #1a1c1f;
}

.metric {
  margin-bottom: 12px;
  padding: 17px 18px;
  display: flex;
  justify-content: space-between;
  border: 1px solid #292c30;
  border-radius: 9px;
  background: #17181a;
}

.metric span { color: #b1bbc5; font-size: 10px; }
.metric strong { color: #eef2f5; font-size: 14px; }
</style>
