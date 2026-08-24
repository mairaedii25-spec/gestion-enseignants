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

      <div class="header-row">

        <h1>Liste des enseignants</h1>

        <button
          class="btn-primary small"
          @click="router.push('/ajout')"
        >
          + Ajouter
        </button>

      </div>


      <div class="card">

        <p
          v-if="message"
          :class="success ? 'message-success' : 'message-error'"
        >
          {{ message }}
        </p>


        <div class="table-container">

          <table>

            <thead>

              <tr>

                <th>Matricule</th>
                <th>Nom</th>
                <th>Taux horaire</th>
                <th>Heures</th>
                <th>Prestation</th>
                <th>Actions</th>

              </tr>

            </thead>


            <tbody>

              <tr
                v-for="enseignant in enseignants"
                :key="enseignant.id"
              >

                <td>{{ enseignant.matricule }}</td>

                <td>{{ enseignant.nom }}</td>

                <td>
                  {{ Number(enseignant.taux_horaire).toLocaleString() }} Ar
                </td>

                <td>
                  {{ enseignant.nombre_heures }}
                </td>

                <td>
                  <strong>
                    {{ Number(enseignant.prestation).toLocaleString() }} Ar
                  </strong>
                </td>

                <td>

                  <button
                    class="btn-edit"
                    @click="modifier(enseignant)"
                  >
                    Modifier
                  </button>

                  <button
                    class="btn-delete"
                    @click="supprimer(enseignant.id)"
                  >
                    Supprimer
                  </button>

                </td>

              </tr>


              <tr v-if="enseignants.length === 0">

                <td colspan="6" class="empty">
                  Aucun enseignant enregistré
                </td>

              </tr>

            </tbody>

          </table>

        </div>

      </div>


      <!-- MODIFICATION -->

      <div
        v-if="editing"
        class="modal-background"
      >

        <div class="modal">

          <h2>Modifier l'enseignant</h2>


          <form @submit.prevent="enregistrerModification">

            <div class="form-group">

              <label>Matricule</label>

              <input
                v-model="form.matricule"
                required
              >

            </div>


            <div class="form-group">

              <label>Nom</label>

              <input
                v-model="form.nom"
                required
              >

            </div>


            <div class="form-group">

              <label>Taux horaire</label>

              <input
                v-model="form.taux_horaire"
                type="number"
                required
              >

            </div>


            <div class="form-group">

              <label>Nombre d'heures</label>

              <input
                v-model="form.nombre_heures"
                type="number"
                required
              >

            </div>


            <div class="modal-actions">

              <button
                type="button"
                class="btn-cancel"
                @click="editing = false"
              >
                Annuler
              </button>

              <button
                type="submit"
                class="btn-primary"
              >
                Enregistrer
              </button>

            </div>

          </form>

        </div>

      </div>

    </main>

  </div>

</template>


<script setup>

import { ref, reactive, onMounted } from "vue"
import { useRouter } from "vue-router"

const router = useRouter()

const enseignants = ref([])

const message = ref("")
const success = ref(false)

const editing = ref(false)

const form = reactive({
  id: null,
  matricule: "",
  nom: "",
  taux_horaire: "",
  nombre_heures: ""
})


async function chargerEnseignants() {

  try {

    const response = await fetch(
      "http://localhost/gestion-enseignants-api/enseignants.php"
    )

    const data = await response.json()

    if (data.success) {
      enseignants.value = data.enseignants
    }

  } catch (error) {

    message.value =
      "Impossible de récupérer les enseignants"

    success.value = false

  }

}


function modifier(enseignant) {

  form.id = enseignant.id
  form.matricule = enseignant.matricule
  form.nom = enseignant.nom
  form.taux_horaire = enseignant.taux_horaire
  form.nombre_heures = enseignant.nombre_heures

  editing.value = true

}


async function enregistrerModification() {

  try {

    const response = await fetch(
      "http://localhost/gestion-enseignants-api/enseignants.php",
      {
        method: "PUT",

        headers: {
          "Content-Type": "application/json"
        },

        body: JSON.stringify(form)
      }
    )

    const data = await response.json()

    message.value = data.message
    success.value = data.success

    editing.value = false

    if (data.success) {
      await chargerEnseignants()
    }

  } catch (error) {

    success.value = false

    message.value =
      "Erreur lors de la modification"

  }

}


async function supprimer(id) {

  if (!confirm("Voulez-vous vraiment supprimer cet enseignant ?")) {
    return
  }

  try {

    const response = await fetch(
      `http://localhost/gestion-enseignants-api/enseignants.php?id=${id}`,
      {
        method: "DELETE"
      }
    )

    const data = await response.json()

    message.value = data.message
    success.value = data.success

    if (data.success) {
      await chargerEnseignants()
    }

  } catch (error) {

    success.value = false

    message.value =
      "Erreur lors de la suppression"

  }

}


function logout() {

  localStorage.removeItem("connected")
  localStorage.removeItem("user")

  router.push("/login")

}


onMounted(() => {
  chargerEnseignants()
})

</script>