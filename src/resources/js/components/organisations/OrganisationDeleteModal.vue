<template>
<BaseModal :active="active" title="Удалить организацию" @close="$emit('close')">

    <div class="modal__form">
        <p>Удалить организацию {{ organisation?.name }} ?</p>

        <button class="btn btn_theme_danger" @click="deleteOrganisation">
            Удалить
        </button>
    </div>

</BaseModal>
</template>

<script setup>
import axios from 'axios'
import BaseModal from "@/components/ui/BaseModal.vue"
import { useAlert } from '@/composables/useAlert'

const props = defineProps({
    active:Boolean,
    organisation:Object
})

const emit = defineEmits(['close','deleted'])
const { showAlert } = useAlert()

const deleteOrganisation = async () => {

    try{

        await axios.delete(route('organisations.destroy', props.organisation.id),{withCredentials:true})

        showAlert('Организация удалена','success')

        emit('close')
        emit('deleted')

    }catch(err){
        showAlert(err,'error')
    }
}

</script>