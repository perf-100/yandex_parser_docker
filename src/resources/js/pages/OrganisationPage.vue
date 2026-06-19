<template>
    <div class="page-top">

        <div class="page-top_desc">
            <h1>Список организаций</h1>
            <p>Организация, добавленные для парсинга</p>
        </div>
    </div>

    <OrganisationFilter v-model:search="filters.search" />

    <Loader v-if="loading" />

    <div class="table-wrapper" v-else>
        <OrganisationTable :organisations="organisations" @delete="openDeleteModal($event)" @parse="parseOrganisation($event)"/>

        <BasePagination v-if="organisations.meta?.links" :links="organisations.meta?.links || []" @change="loadOrganisations" />
    </div>

    <OrganisationDeleteModal
        :active="deleteModal"
        :organisation="selectedOrganisation"
        @close="deleteModal=false"
        @deleted="handleSaved"
    />
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import { useOrganisations } from '@/composables/useOrganisations'
import { useAlert } from '@/composables/useAlert'

import BasePagination from "@/components/ui/BasePagination.vue"
import Loader from "@/components/ui/Loader.vue"

import OrganisationDeleteModal from '../components/organisations/OrganisationDeleteModal.vue'
import OrganisationFilter from '../components/organisations/OrganisationFilter.vue'
import OrganisationTable from '../components/organisations/OrganisationTable.vue'
import { useOrganisationChannel } from '@/composables/useOrganisationChannel'

const parseOrganisation = async (organisation) => {

    try {
        await axios.post(`/api/organisations/${organisation.id}/parse`)
        showAlert('Парсинг начат', 'success')

    } catch (e) {
        showAlert('Ошибка парсинга', 'error')
    }
}

const { organisations, loading, filters, loadOrganisations, debouncedLoad } = useOrganisations()
const { showAlert } = useAlert()

useOrganisationChannel(organisations)

const deleteModal = ref(false)

const selectedOrganisation = ref(null)

onMounted(loadOrganisations)
watch([() => filters.search], () => debouncedLoad())

const openDeleteModal = (organisation) => {
    selectedOrganisation.value = organisation
    deleteModal.value = true
}

const handleSaved = () => {
    showAlert('Организация изменена','success')
    loadOrganisations()
}

</script>