<script setup lang="ts">
import { User2Icon } from '@lucide/vue';
import { computed } from 'vue';
const props = defineProps({
    variant: 'grid',
    class: '',
});

const isGrid = computed(() => props.variant === 'grid');
const isRow = computed(() => props.variant === 'row');
</script>

<template>
    <div
        v-if="isGrid"
        :class="[
            'flex h-full w-full items-center justify-center object-cover transition group-hover:scale-105',
            props.class,
        ]"
    >
        <User2Icon class="h-75 w-75" />
    </div>

    <div
        v-if="isRow"
        :class="['flex h-32 w-28 flex-none items-center justify-center object-cover', props.class]"
    >
        <User2Icon class="h-full w-full" />
    </div>
</template>
