<template>
    <table class="table">
        <thead>
            <tr>
                <th>Автор</th>
                <th>Оценка</th>
                <th>Дата</th>
                <th>Текст</th>
            </tr>
        </thead>

        <tbody>
            <tr v-for="review in reviews.data" :key="review.id">
                <td>{{ review.author || 'Аноним' }}</td>

                <td>{{ review.rating }}</td>

                <td>{{ review.reviewed_at }}</td>

                <td class="review-text">{{ review.text }}</td>
            </tr>

            <tr v-if="!reviews.data?.length">
                <td colspan="4" class="empty">Нет данных</td>
            </tr>
        </tbody>
    </table>
</template>

<script setup>
defineProps({
    reviews: Object
})
</script>