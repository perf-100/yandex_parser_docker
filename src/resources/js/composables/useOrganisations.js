import { ref, reactive } from 'vue'
import axios from 'axios'
import { useAlert } from '@/composables/useAlert'
import debounce from 'lodash/debounce'

export function useOrganisations() {
    const organisations = ref({})
    const loading = ref(false)
    const { showAlert } = useAlert()

    const filters = reactive({
        search: '',
    })

    const loadOrganisations = async (url = route('organisations.index')) => {
        loading.value = true
        try {
            const { data } = await axios.get(url, {
                params: filters,
                withCredentials: true
            })
            organisations.value = data
        } catch (e) {
            showAlert(e, 'error')
        } finally {
            loading.value = false
        }
    }

    const debouncedLoad = debounce(loadOrganisations, 400)

    return {
        organisations,
        loading,
        filters,
        loadOrganisations,
        debouncedLoad,
    }
}