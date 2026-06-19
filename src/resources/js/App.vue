<template>
  <div class="dashboard">

    <Sidebar v-if="user" />

    <Alert />
    
    <div class="main">

      <Header v-if="user" />
      
      <MobileNav v-if="user" />

      <main class="content">
        <router-view />
      </main>
    </div>

  </div>
</template>

<script setup>
import Header from './components/Header.vue'
import Alert from './components/ui/Alert.vue'
import Sidebar from './components/Sidebar.vue';
import MobileNav from './components/MobileNav.vue';

import { watch, onMounted } from 'vue'
import { fetchUser, user } from './auth'

onMounted(async () => { await fetchUser() })

</script>