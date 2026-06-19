<template>
    <div class="profile__card card">
        <h2 class="profile__title">Профиль</h2>

        <div class="profile__form" v-if="user">

            <div class="profile-row">
                <span>Имя</span>
                <strong>{{ user.name }}</strong>
            </div>

            <div class="profile-row">
                <span>Email</span>
                <strong>{{ user.email }}</strong>
            </div>

            <div class="profile-row">
                <span>Дата регистрации</span>
                <strong>{{ formatDate(user.created_at) }}</strong>
            </div>

            <button class="btn" @click="handleLogout">Выйти</button>

        </div>
    </div>
</template>

<script setup>
import axios from 'axios'
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { user, logout } from '../auth.js'

const router = useRouter()

async function handleLogout() {
    await logout()
    router.push('/login')
}

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU')
}

</script>