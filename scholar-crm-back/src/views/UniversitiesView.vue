<script setup>
const universities = [
  {
    id: 1,
    name: 'University of Vienna',
    country: 'Austria',
    city: 'Vienna',
  },
  {
    id: 2,
    name: 'Harvard University',
    country: 'USA',
    city: 'Cambridge',
  },
]
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <p class="eyebrow">Institutions</p>
        <h2>Universities</h2>
      </div>

      <button class="primary-button">
        + New University
      </button>
    </div>

    <div class="panel">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Country</th>
            <th>City</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="university in universities"
            :key="university.id"
          >
            <td>{{ university.name }}</td>
            <td>{{ university.country }}</td>
            <td>{{ university.city }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>