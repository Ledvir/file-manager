<template>
    <Modal :show="modelValue" @show="onShow" max-width="sm">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                Share Files
            </h2>
            <div class="mt-6">
                <InputLabel for="shareEmail" value="Enter Email Addresses" class="sr-only"></InputLabel>

                <TextInput type="text" ref="emailInput" id="shareEmail" v-model="form.emails" class="mt-1 block w-full"
                    placeholder="Enter Email Addresses" @keyup.enter="share"></TextInput>
                <InputError :message="form.errors.name" class="mt-2"></InputError>
            </div>
            <div class="mt-6 flex justify-end">
                <SecondaryButton @click="closeModal">Cancel</SecondaryButton>
                <PrimaryButton class="ml-3" :class="{ 'opacity-25': form.processing }" @click="share"
                    :disabled="form.processing">
                    Submit
                </PrimaryButton>
            </div>
        </div>
    </Modal>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import InputError from '../InputError.vue';
import InputLabel from '../InputLabel.vue';
import Modal from '../Modal.vue';
import TextInput from '../TextInput.vue';
import SecondaryButton from '../SecondaryButton.vue';
import PrimaryButton from '../PrimaryButton.vue';
import { nextTick, ref } from 'vue';

const form = useForm({
    email: null,
    file_ids: []
})
const page = usePage();

const folderNameInput = ref(null)

const { modelValue } = defineProps({
    modelValue: Boolean
})

const emit = defineEmits(['update:modelValue'])

function onShow() {
    nextTick(() => folderNameInput.value.focus())
}

function share() {
    form.parent_id = page.props.folder.id
    form.post(route('file.share'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal()
            form.reset();
            // Show success notification            
        },
        onError: () => folderNameInput.value.focus()
    })
}

function closeModal() {
    emit('update:modelValue')
    form.clearErrors();
    form.reset()
}
</script>