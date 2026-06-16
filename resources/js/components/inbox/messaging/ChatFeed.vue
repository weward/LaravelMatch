<script setup>
import { ref, watch } from 'vue';

const props = defineProps(['loading']);

const isLoading = ref(true);

watch(
    () => props.loading,
    async (updatedValue) => {
        isLoading.value = updatedValue;
    },
);
</script>

<template>
    <div class="flex-1 space-y-3 overflow-y-auto p-4">
        <div v-if="isLoading" class="">
            <div class="text-primary-muted w-full p-2 text-center">
                Loading...
            </div>
        </div>
        <div ref="chatFeedElem" v-show="!isLoading" class="overflow-y-auto">
            <slot />
        </div>
    </div>
</template>
