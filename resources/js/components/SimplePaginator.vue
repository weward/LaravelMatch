<script setup>
import { computed } from 'vue';
import Button from './ui/button/Button.vue';

const props = defineProps(['entities']);

const emit = defineEmits(['previous', 'next']);

const prevPage = computed(() =>
    props.entities?.prev_page_url ? props.entities?.current_page - 1 : null,
);
const nextPage = computed(() =>
    props.entities?.next_page_url ? props.entities?.current_page + 1 : null,
);
const totalPages = computed(() =>
    props.entities?.data
        ? Math.max(
              1,
              Math.ceil(props.entities?.total / props.entities?.per_page),
          )
        : 0,
);

const goToPrevPage = () => {
    if (!prevPage.value) {
        return;
    }

    emit('previous', prevPage.value);
};

const goToNextPage = () => {
    if (!nextPage.value) {
        return;
    }

    emit('next', nextPage.value);
};
</script>

<template>
    <div v-if="totalPages > 1" class="mt-8 flex justify-center gap-2">
        <Button
            variant="outline"
            size="sm"
            :disabled="!prevPage"
            @click="() => goToPrevPage()"
        >
            Previous
        </Button>

        <Button
            variant="outline"
            size="sm"
            :disabled="!nextPage"
            @click="() => goToNextPage()"
        >
            Next
        </Button>
    </div>
</template>
