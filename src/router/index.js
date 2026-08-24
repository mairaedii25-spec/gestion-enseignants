import { createRouter, createWebHistory } from 'vue-router'

import Login from '../views/Login.vue'
import Ajout from '../views/Ajout.vue'
import Liste from '../views/Liste.vue'
import Bilan from '../views/Bilan.vue'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/',
      redirect: '/login'
    },

    {
      path: '/login',
      component: Login
    },

    {
      path: '/ajout',
      component: Ajout,
      meta: { requiresAuth: true }
    },

    {
      path: '/liste',
      component: Liste,
      meta: { requiresAuth: true }
    },

    {
      path: '/bilan',
      component: Bilan,
      meta: { requiresAuth: true }
    }
  ]
})

router.beforeEach((to, from, next) => {

  const connected = localStorage.getItem("connected")

  if (to.meta.requiresAuth && !connected) {
    next("/login")
  } else {
    next()
  }

})

export default router