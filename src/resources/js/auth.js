import { ref } from 'vue'
import axios from 'axios'

export const user = ref(null)

export const authInitialized = ref(false)

let fetchPromise = null

export async function fetchUser() {

    if (fetchPromise) {
        return fetchPromise
    }

    fetchPromise = (async () => {

        try {

            const res = await axios.get(
                route('user'),
                {
                    withCredentials: true
                }
            )

            user.value = res.data

        } catch {

            user.value = null

        } finally {

            authInitialized.value = true
        }

    })()

    await fetchPromise

    fetchPromise = null
}

export async function logout() {
    try {
        await axios.post(route('logout'), {}, { withCredentials: true })
    } catch (err) {
        console.warn('Ошибка логаута', err)
    }

    user.value = null

    // чтобы следующий логин прошёл
    try {
        await axios.get(route('sanctum.csrf-cookie'), { withCredentials: true })
    } catch (err) {
        console.warn('Не удалось обновить CSRF cookie', err)
    }
}