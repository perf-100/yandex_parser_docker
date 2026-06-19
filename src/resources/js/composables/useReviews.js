import { ref, reactive } from 'vue'
import axios from 'axios'
import { useAlert } from '@/composables/useAlert'
import debounce from 'lodash/debounce'

export function useReviews(organisationId) {
    const reviews = ref({})
    const loading = ref(false)
    const { showAlert } = useAlert()

    const filters = reactive({
        search: '',
    })

    const loadReviews = async (url = route('reviews.index', organisationId)) => {
        loading.value = true
        try {
            const { data } = await axios.get(url, {
                params: filters,
                withCredentials: true
            })
            reviews.value = data
        } catch (e) {
            showAlert(e, 'error')
        } finally {
            loading.value = false
        }
    }

    const debouncedLoad = debounce(loadReviews, 400)

    return {
        reviews,
        loading,
        filters,
        loadReviews,
        debouncedLoad,
    }
}