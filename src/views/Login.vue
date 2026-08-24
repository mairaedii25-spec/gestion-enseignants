<template>

  <div class="login-page">

    <div class="login-card">

      <h1>Gestion des enseignants</h1>

      <p class="subtitle">
        Connexion à votre espace
      </p>

      <form @submit.prevent="connexion">

        <div class="form-group">

          <label>Email</label>

          <input
            v-model="email"
            type="email"
            placeholder="admin@gmail.com"
            required
          >

        </div>

        <div class="form-group">

          <label>Mot de passe</label>

          <input
            v-model="mot_de_passe"
            type="password"
            placeholder="Mot de passe"
            required
          >

        </div>

        <button class="btn-primary" type="submit">
          Se connecter
        </button>

      </form>

      <p
        v-if="message"
        :class="success ? 'message-success' : 'message-error'"
      >
        {{ message }}
      </p>

    </div>

  </div>

</template>


<script setup>

import { ref } from "vue"
import { useRouter } from "vue-router"

const router = useRouter()

const email = ref("")
const mot_de_passe = ref("")
const message = ref("")
const success = ref(false)

async function connexion() {

  message.value = ""

  try {

    const response = await fetch(
      "http://localhost/gestion-enseignants-api/login.php",
      {
        method: "POST",

        headers: {
          "Content-Type": "application/json"
        },

        body: JSON.stringify({
          email: email.value,
          mot_de_passe: mot_de_passe.value
        })
      }
    )

    const data = await response.json()

    success.value = data.success
    message.value = data.message

    if (data.success) {

      localStorage.setItem("connected", "true")

      localStorage.setItem(
        "user",
        JSON.stringify(data.user)
      )

      setTimeout(() => {
        router.push("/ajout")
      }, 700)
    }

  } catch (error) {

    success.value = false

    message.value =
      "Impossible de contacter le serveur PHP"

  }
}

</script>