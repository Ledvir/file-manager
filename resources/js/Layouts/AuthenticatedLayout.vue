<template>
    <div class="h-screen bg-gray-50 flex w-full gap-4">
        <Navigation />

        <main @drop.prevent="handleDrop" @dragover.prevent="onDragOver" @dragleave.prevent="onDragLeave"
            class="flex flex-col flex-1 px-4 overflow-hidden">

            <template v-if="dragOver" class="text-gray-500 text-center py-8 text-sm">Drop files here to upload</template>
            <template v-else>
                <div class="flex items-center justify-between w-full">
                    <SearchForm />
                    <UserSettingsDropDown />
                </div>
                <div class="flex-1 flex flex-col overflow-hidden">
                    <slot />
                </div>
            </template>
        </main>
    </div>
</template>

<script setup>
import Navigation from '@/Components/app/Navigation.vue';
import SearchForm from '@/Components/app/SearchForm.vue';
import UserSettingsDropDown from '@/Components/app/UserSettingsDropDown.vue';
import { emitter, FILE_UPLOAD_STARTED } from '@/event-bus';
import { onMounted, ref } from 'vue';

const dragOver = ref(false)

function handleDrop() {
    dragOver.value = false;
    const files = ev.dataTransfer.files
    console.log(files);
    if (!files.length) {
        return;
    }

    uploadFiles(files);
}

function onDragOver() {
    dragOver.value = true;
}

function onDragLeave(params) {
    dragOver.value = false;
}

function uploadFiles(files) {
    console.log(files);
}

onMounted(() => {
    emitter.on(FILE_UPLOAD_STARTED, uploadFiles);
})

</script>