<template>
    <div class="page-top">

        <div class="page-top_desc">
            <h1>Список отзывов</h1>

            <p>Подробное описание отзывов организации в карточке</p>
        </div>
    </div>

    <ReviewFilter v-model:search="filters.search" />

    <Loader v-if="loading" />

    <div class="table-wrapper" v-else>
        <ReviewTable :reviews="reviews" />

        <BasePagination v-if="reviews.meta?.links" :links="reviews.meta?.links || []" @change="loadReviews" />
    </div>

</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import { useReviews } from '@/composables/useReviews'

import BasePagination from "@/components/ui/BasePagination.vue"
import Loader from "@/components/ui/Loader.vue"

import ReviewFilter from '../components/reviews/ReviewFilter.vue'
import ReviewTable from '../components/reviews/ReviewTable.vue'
import { useRoute } from 'vue-router'

const route = useRoute()

const { reviews, loading, filters, loadReviews, debouncedLoad } = useReviews(route.params.organisation)

onMounted(loadReviews)
watch([() => filters.search], () => debouncedLoad())

</script>