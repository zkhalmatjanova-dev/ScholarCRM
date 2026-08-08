<script setup>
const professors = [
  {
    id: 1,
    name: 'Dr. Anna Müller',
    university: 'University of Vienna',
    country: 'Austria',
    specialty: 'Digital Humanities',
  },
  {
    id: 2,
    name: 'Prof. James Carter',
    university: 'Harvard University',
    country: 'USA',
    specialty: 'Turkic Studies',
  },
]
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <p class="eyebrow">Contacts</p>
        <h2>Professors</h2>
      </div>

      <button class="primary-button">
        + New Professor
      </button>
    </div>

    <div class="panel">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>University</th>
            <th>Country</th>
            <th>Specialty</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="professor in professors"
            :key="professor.id"
          >
            <td>{{ professor.name }}</td>
            <td>{{ professor.university }}</td>
            <td>{{ professor.country }}</td>
            <td>{{ professor.specialty }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>