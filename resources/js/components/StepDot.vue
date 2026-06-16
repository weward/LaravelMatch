<script setup>
import { Check } from '@lucide/vue';
import { ref, watch } from 'vue';

const props = defineProps(['done', 'active', 'stepNumber']);

const isDone = ref(props.done);
const isActive = ref(props.active);
const step = ref(props.stepNumber);

watch(
    () => props.done,
    (updatedValue) => (isDone.value = updatedValue),
);
watch(
    () => props.active,
    (updatedValue) => (isActive.value = updatedValue),
);
watch(
    () => props.stepNumber,
    (updatedValue) => (stepNumber.value = updatedValue),
);
</script>

<template>
    <div
        :class="[
            'flex h-7 w-7 items-center justify-center rounded-full border text-xs font-medium',
            {
                'border-primary bg-primary text-primary-foreground': isDone,
                'bg-primary text-primary-foreground': !isDone && isActive,
                'border-border text-muted-foreground': !isDone && !isActive,
            },
        ]"
    >
        <Check v-if="isDone" class="[h-4 w-4" />
        <span v-if="!isDone">{{ stepNumber }}</span>
    </div>
</template>
