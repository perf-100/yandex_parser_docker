<template>
    <table class="table">
        <thead>
            <tr>
                <th>Название</th>
                <th>Рейтинг</th>
                <th>Отзывы</th>
                <th>Оценки</th>
                <th>Последний парсинг</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>

        <tbody>
            <tr v-for="organisation in organisations.data" :key="organisation.id">
                <td>
                    <div>
                        <strong>{{ organisation.name }}</strong>
                        <a :href="organisation.yandex_url" target="_blank" class="org-link">
                            {{ organisation.yandex_url }}
                        </a>
                    </div>
                </td>

                <td>{{ organisation.rating ?? '-' }}</td>

                <td>{{ organisation.reviews_count }}</td>

                <td>{{ organisation.ratings_count }}</td>

                <td>{{ organisation.last_parsed_at ?? 'Никогда' }}</td>

                <td>
                    <div>
                        <strong>{{ organisation.parse_status }}</strong>
                        <div>
                            {{ organisation.parse_message }}
                        </div>
                    </div>
                </td>

                <td class="actions">
                    <router-link :to="`/organisations/${organisation.id}/reviews`" class="btn">Отзывы</router-link>
                    <button class="btn" @click="emit('parse', organisation)">Парсить</button>
                    <button class="btn" @click="emit('delete', organisation)">Удалить</button>
                </td>
            </tr>

            <tr v-if="!organisations.data?.length">
                <td colspan="7" class="empty">Нет данных</td>
            </tr>
        </tbody>
    </table>
</template>

<script setup>

defineProps({
    organisations: Object
})

const emit = defineEmits([
    "delete", "parse"
])

</script>