<template>
    <div class="filters">
        <div class="field">
            <label class="field__label">Поиск</label>
            <input class="input" placeholder="Автор или комментарий" :value="search" @input="$emit('update:search', $event.target.value)" />
        </div>
    </div>
</template>

<script setup>
defineProps({
    search: String,
})

const emit = defineEmits(['update:search'])

</script>