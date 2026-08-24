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

      <h1>Ajouter un enseignant</h1>

      <div class="card">

        <form @submit.prevent="ajouter">

          <div class="form-group">

            <label>Matricule</label>

            <input
              v-model="form.matricule"
              type="text"
              placeholder="Ex : ENS001"
              required
            >

          </div>


          <div class="form-group">

            <label>Nom</label>

            <input
              v-model="form.nom"
              type="text"
              placeholder="Nom de l'enseignant"
              required
            >

          </div>


          <div class="form-group">

            <label>Taux horaire</label>

            <input
              v-model="form.taux_horaire"
              type="number"
              min="0"
              placeholder="Ex : 5000"
              required
            >

          </div>


          <div class="form-group">

            <label>Nombre d'heures</label>

            <input
              v-model="form.nombre_heures"
              type="number"
              min="0"
              placeholder="Ex : 20"
              required
            >

          </div>


          <div class="preview">

            Prestation :

            <strong>
              {{ prestation.toLocaleString() }} Ar
            </strong>

          </div>


          <button class="btn-primary">
            Ajouter l'enseignant
          </button>

        </form>


        <p
          v-if="message"
          :class="success ? 'message-success' : 'message-error'"
        >
          {{ message }}
        </p>

      </div>

    </main>

  </div>

</template>


<script setup>

import { reactive, ref, computed } from "vue"
import { useRouter } from "vue-router"

const router = useRouter()

const form = reactive({
  matricule: "",
  nom: "",
  taux_horaire: "",
  nombre_heures: ""
})

const message = ref("")
const success = ref(false)

const prestation = computed(() => {

  return (
    Number(form.taux_horaire || 0) *
    Number(form.nombre_heures || 0)
  )

})


async function ajouter() {

  message.value = ""

  try {

    const response = await fetch(
      "http://localhost/gestion-enseignants-api/enseignants.php",
      {
        method: "POST",

        headers: {
          "Content-Type": "application/json"
        },

        body: JSON.stringify(form)
      }
    )

    const data = await response.json()

    success.value = data.success
    message.value = data.message

    if (data.success) {

      form.matricule = ""
      form.nom = ""
      form.taux_horaire = ""
      form.nombre_heures = ""

    }

  } catch (error) {

    success.value = false

    message.value =
      "Erreur de connexion au serveur"

  }

}


function logout() {

  localStorage.removeItem("connected")
  localStorage.removeItem("user")

  router.push("/login")

}

</script>