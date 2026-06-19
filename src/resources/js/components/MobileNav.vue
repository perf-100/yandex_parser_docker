<template>
    <nav class="mobile-nav">
        <router-link to="/" class="mobile-nav__item">
            <i class="las la-home"></i>
        </router-link>

        <router-link to="/settings" class="mobile-nav__item">
            <i class="las la-cog"></i>
        </router-link>

        <router-link to="/organisations" class="mobile-nav__item">
            <i class="las la-cube"></i>
        </router-link>
    </nav>
</template>

<script setup>
import { user } from '../auth.js'
import { useRouter } from 'vue-router'

const router = useRouter()
</script>