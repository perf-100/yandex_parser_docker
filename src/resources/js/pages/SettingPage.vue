<template>
    <div class="settings__card card">
        <h2 class="settings__title">Добавить организацию</h2>

        <form class="settings__form" @submit.prevent="submit">

            <input v-model="yandexName" class="input" type="text" placeholder="Название" required>

            <input v-model="yandexUrl" class="input" type="url" placeholder="https://yandex.ru/maps/org/***/***/reviews" required>

            <button class="btn" :disabled="loading">{{ loading ? 'Сохранение...' : 'Добавить организацию' }}</button>

        </form>
    </div>

</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import { useAlert } from '@/composables/useAlert'

const { showAlert } = useAlert()

const loading = ref(false)

const yandexUrl = ref('')
const yandexName = ref('')

async function submit() {

    loading.value = true

    try {

        await axios.post( route('organisations.store'), { yandex_url: yandexUrl.value, name: yandexName.value })

        showAlert('Организация добавлена', 'success')

        yandexName.value = ''
        yandexUrl.value = ''

    } catch (e) {

        if (e.response?.status === 422) {
            const firstError = Object.values(e.response.data.errors)[0][0]

            showAlert(firstError, 'error')

        } else {
            showAlert(e.response?.data?.message ?? 'Ошибка сохранения', 'error')
        }

    } finally {
        loading.value = false
    }
}

</script>