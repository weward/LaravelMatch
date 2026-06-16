<script setup>
import { Upload } from '@lucide/vue';
import Label from '@/components/ui/label/Label.vue';
import InputError from '@/components/InputError.vue';
import { onMounted, ref, watch } from 'vue';

const props = defineProps(['savedImage', 'error']);

const preview = ref(null);
const errorMessage = ref(null);
const showUploadForm = ref(preview === null);

const handleFile = (e) => {
    const f = e.target.files?.[0];

    if (!f) {
        return;
    }

    const reader = new FileReader();
    reader.onload = () => (preview.value = reader.result);
    reader.readAsDataURL(f);

    showUploadForm.value = false;
};

watch(
    () => props.savedImage,
    (updatedValue) => (preview.value = updatedValue),
);

watch(
    () => props.error,
    (updatedValue) => {
        errorMessage.value = updatedValue;
    },
);

onMounted(() => {
    preview.value = props.savedImage ?? null;
    errorMessage.value = props.error;
});
</script>

<template>
    <div class="grid gap-2">
        <Label
            for="profile_image"
            class="relative flex aspect-square h-full w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-lg border-2 border-dashed border-border bg-muted/40 transition hover:bg-muted"
        >
            <div v-if="preview && !showUploadForm" class="relative h-full w-full">
                <img :src="preview" alt="preview" class="h-full w-full rounded-lg object-cover" />
                <div
                    class="absolute bottom-0 flex h-[50px] w-full items-center justify-center bg-gray-800/45 text-white"
                >
                    <div @click="() => (showUploadForm = true)" class="text-center">
                        Change Image
                    </div>
                </div>
            </div>

            <div v-show="!preview || showUploadForm">
                <Upload class="h-8 w-8 text-muted-foreground" />
                <span class="text-sm text-muted-foreground"> Click to upload a photo </span>
            </div>

            <input
                id="profile_image"
                name="profile_image"
                type="file"
                accept="image/*"
                class="hidden"
                @input="(e) => e.target.files[0]"
                @change="(e) => handleFile(e)"
            />

            <InputError :message="errorMessage" />
        </Label>
    </div>
</template>
