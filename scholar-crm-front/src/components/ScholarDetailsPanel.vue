<script setup>
defineProps({
  scholar: { type: Object, required: true },
})
defineEmits(['close'])
</script>

<template>
  <aside class="details">
    <header>
      <div>
        <div class="eyebrow">ACADEMIC PROFILE</div>
        <h2>{{ scholar.name }}</h2>
      </div>
      <button type="button" @click="$emit('close')">×</button>
    </header>

    <div class="meta">
      <div><span>Position</span><strong>{{ scholar.position || '—' }}</strong></div>
      <div><span>University</span><strong>{{ scholar.university }}</strong></div>
      <div><span>Department</span><strong>{{ scholar.department || '—' }}</strong></div>
      <div><span>Office</span><strong>{{ scholar.office || '—' }}</strong></div>
      <div><span>Email</span><strong>{{ scholar.email || '—' }}</strong></div>
    </div>

    <section>
      <h3>Research focus</h3>
      <p>{{ scholar.specialty }}</p>
      <ul>
        <li v-for="interest in scholar.interests || []" :key="interest">{{ interest }}</li>
      </ul>
    </section>

    <a v-if="scholar.source" :href="scholar.source" target="_blank" rel="noreferrer">
      Official university source ↗
    </a>
  </aside>
</template>

<style scoped>
.details {
  width: min(390px, 100%);
  height: 100vh;
  padding: 34px 28px;
  background: #151617;
  color: #d8dde3;
  border-left: 1px solid #292c30;
  overflow-y: auto;
}

header {
  display: flex;
  justify-content: space-between;
  gap: 18px;
}

.eyebrow { color: #7f8994; font-size: 8px; letter-spacing: 1px; }
h2 { margin-top: 6px; color: #eff2f5; font-size: 22px; line-height: 1.2; }

header button {
  border: 0;
  background: transparent;
  color: #7f8994;
  font-size: 22px;
  cursor: pointer;
}

.meta {
  margin-top: 28px;
  display: grid;
  gap: 14px;
}

.meta div {
  padding-bottom: 13px;
  border-bottom: 1px solid #2a2d31;
}

.meta span {
  display: block;
  margin-bottom: 5px;
  color: #76808b;
  font-size: 8px;
  letter-spacing: .7px;
  text-transform: uppercase;
}

.meta strong {
  color: #cbd2da;
  font-size: 10px;
  font-weight: 500;
  line-height: 1.45;
}

section { margin-top: 26px; }
h3 { color: #eef2f5; font-size: 11px; }
p { margin-top: 9px; color: #aab2bb; font-size: 10px; line-height: 1.55; }

ul {
  margin-top: 14px;
  padding-left: 18px;
  color: #9da6b0;
  font-size: 10px;
  line-height: 1.7;
}

a {
  display: inline-block;
  margin-top: 28px;
  color: #54b6ef;
  font-size: 10px;
  text-decoration: none;
}
</style>
