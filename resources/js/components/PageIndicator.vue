<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps(['entities']);

const currentPage = computed(() => props.entities?.current_page ?? 0);
const totalPages = computed(() =>
    props.entities?.data
        ? Math.max(1, Math.ceil(props.entities?.total / props.entities?.per_page))
        : 0,
);
</script>

<template>
    <div class="text-sm text-muted-foreground">Page {{ currentPage }} of {{ totalPages }}</div>
</template>
