<template>

  <div class="app-layout">

    <nav class="sidebar">

      <h2>Gestion</h2>

      <router-link to="/ajout">
        Ajouter
      </router-link>

      <router-link to="/liste">
        Enseignants
      </router-link>

      <router-link to="/bilan">
        Bilan
      </router-link>

      <button @click="logout" class="logout">
        Déconnexion
      </button>

    </nav>


    <main class="content">

      <h1>Bilan des prestations</h1>


      <div class="stats-grid">

        <div class="stat-card">

          <span>Nombre d'enseignants</span>

          <strong>
            {{ bilan.nombre_enseignants }}
          </strong>

        </div>


        <div class="stat-card">

          <span>Total</span>

          <strong>
            {{ format(bilan.total) }} Ar
          </strong>

        </div>


        <div class="stat-card">

          <span>Minimum</span>

          <strong>
            {{ format(bilan.minimum) }} Ar
          </strong>

        </div>


        <div class="stat-card">

          <span>Maximum</span>

          <strong>
            {{ format(bilan.maximum) }} Ar
          </strong>

        </div>

      </div>


      <div class="card chart-card">

        <h2>Prestations par enseignant</h2>

        <canvas ref="canvas"></canvas>

      </div>

    </main>

  </div>

</template>


<script setup>

import { ref, onMounted, nextTick } from "vue"
import { useRouter } from "vue-router"
import Chart from "chart.js/auto"

const router = useRouter()

const canvas = ref(null)

let chart = null

const bilan = ref({
  nombre_enseignants: 0,
  total: 0,
  minimum: 0,
  maximum: 0
})

const graphique = ref([])


function format(value) {

  return Number(value || 0).toLocaleString()

}


async function chargerBilan() {

  try {

    const response = await fetch(
      "http://localhost/gestion-enseignants-api/bilan.php"
    )

    const data = await response.json()

    if (!data.success) {
      return
    }

    bilan.value = data.bilan

    graphique.value = data.graphique

    await nextTick()

    creerGraphique()

  } catch (error) {

    console.error(error)

  }

}


function creerGraphique() {

  if (chart) {
    chart.destroy()
  }

  chart = new Chart(canvas.value, {

    type: "bar",

    data: {

      labels: graphique.value.map(
        item => item.nom
      ),

      datasets: [

        {
          label: "Prestation (Ar)",

          data: graphique.value.map(
            item => Number(item.prestation)
          )
        }

      ]

    },

    options: {

      responsive: true,

      plugins: {

        legend: {
          display: true
        }

      },

      scales: {

        y: {
          beginAtZero: true
        }

      }

    }

  })

}


function logout() {

  localStorage.removeItem("connected")
  localStorage.removeItem("user")

  router.push("/login")

}


onMounted(() => {
  chargerBilan()
})

</script>