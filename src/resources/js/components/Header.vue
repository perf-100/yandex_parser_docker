<template>
    <header class="header">

        <div class="header-left">
            <router-link to="/"  class="logo">
                <div class="logo-icon">
                    <i class="las la-wave-square"></i>
                </div>
            </router-link>

            <div class="header__title-wrapper">
                <p v-if="showBack" class="header__back" @click="goBack">Вернуться назад</p>

                <span class="header__title">
                    {{ title }}
                </span>
            </div>
        </div>

        <div class="header-right">
            <router-link to="/profile" class="profile">
                <img src="/public/img/avatar.png" alt="">

                <div class="profile-block">
                    <strong>{{ user.name }}</strong>
                    <span>{{ user.email }}</span>
                </div>
            </router-link>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { user } from '../auth.js'

const route = useRoute()
const router = useRouter()

const title = computed(() => {
    return route.meta.title || 'Тестовое задание'
})

const showBack = computed(() => {
    return route.meta.back || false
})

function goBack() {
    router.back()
}
</script>