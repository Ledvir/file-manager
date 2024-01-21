<template>
    <Modal :show="props.modelValue" @show="onShow" max-width="sm">
        <div class="p-6">
            <h2 class="text-lg font-medium text-gray-900">
                Share Files
            </h2>
            <div class="mt-6">
                <InputLabel for="shareEmail" value="Enter Email Addresses" class="sr-only"></InputLabel>

                <TextInput type="text" ref="emailInput" id="shareEmail" v-model="form.email"
                    :class="form.errors.email ? 'border-red-500 focus:border-red-500 focus:ring-red-500' : ''"
                    class="mt-1 block w-full" placeholder="Enter Email Addresses" @keyup.enter="share"></TextInput>
                <InputError :message="form.errors.email" class="mt-2"></InputError>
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
import { showSuccessNotification } from '@/event-bus';

const form = useForm({
    email: null,
    all: false,
    ids: [],
    parent_id: null
})
const page = usePage();

const emailInput = ref(null)

const props = defineProps({
    modelValue: Boolean,
    allSelected: Boolean,
    selectedIds: Array
})

const emit = defineEmits(['update:modelValue'])

function onShow() {
    nextTick(() => emailInput.value.focus())
}

function share() {
    form.parent_id = page.props.folder.id
    console.log(props.selectedIds, props.allSelected);
    if (props.allSelected) {
        form.all = true;
        form.ids = [];
    } else {
        form.ids = props.selectedIds
    }
    const email = form.email
    form.post(route('file.share'), {
        preserveScroll: true,
        onSuccess: () => {
            closeModal()
            form.reset();
            // Show success notification
            showSuccessNotification(`Selected files will be shared to "${email}" if the emails exist in the system`)
        },
        onError: () => emailInput.value.focus()
    })
}

function closeModal() {
    emit('update:modelValue')
    form.clearErrors();
    form.reset()
}
</script>