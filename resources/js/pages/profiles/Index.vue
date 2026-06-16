<script setup>
import { onMounted, ref, watch } from 'vue';
import { Deferred, Link, router } from '@inertiajs/vue3';
import GridCard from '@/components/profiles/GridCard.vue';
import RowCard from '@/components/profiles/RowCard.vue';
import FormFilter from '@/components/profiles/FormFilter.vue';
import PageIndicator from '@/components/PageIndicator.vue';
import SimplePaginator from '@/components/SimplePaginator.vue';
import PageHeading from '@/components/PageHeading.vue';

const props = defineProps(['users', 'filterParams', 'filterOptions']);

const layout = ref('grid');
const filtered = ref([]);
const loading = ref(false);

const filter = (params, selectedLayout) => {
    const data = { ...params, page: 1 };
    layout.value = selectedLayout;

    router.reload({ data });
};

const goToPrevPage = (prevPage) => {
    router.reload({ data: { page: prevPage } });
};

const goToNextPage = (nextPage) => {
    router.reload({ data: { page: nextPage } });
};

const updateState = (payload) => {
    filtered.value = payload?.data;
};

const initRouterListeners = () => {
    router.on('start', () => (loading.value = true));
    router.on('finish', () => (loading.value = false));
};

watch(
    () => props.users,
    (updatedValue) => updateState(updatedValue),
);

onMounted(() => {
    initRouterListeners();
});
</script>

<template>
    <div class="">
        <main class="mx-auto max-w-6xl px-4 py-10">
            <div class="mb-8 flex flex-col gap-2">
                <PageHeading title="Discover" class="sm:text-5xl" />
                <p class="text-muted-foreground">{{ props.users?.total }} people near you</p>
            </div>

            <div class="mb-6 flex items-center justify-between">
                <FormFilter
                    class="cursor-pointer"
                    :layout="layout"
                    :loading="loading"
                    :options="props.filterOptions"
                    :filterParams="props.filterParams"
                    @submit="(params, layout) => filter(params, layout)"
                />

                <PageIndicator :entities="props.users" />
            </div>

            <Deferred data="users">
                <template #fallback>
                    <div class="w-full py-10 text-center">Loading...</div>
                </template>

                <div
                    :class="[
                        {
                            'grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4':
                                layout === 'grid',
                        },
                        { 'flex flex-col gap-4': layout !== 'grid' },
                    ]"
                >
                    <Link v-for="user in filtered" :key="user.id" :href="`/profiles/${user.id}`">
                        <GridCard v-if="layout === 'grid'" :user="user" />
                        <RowCard v-if="layout !== 'grid'" :user="user" />
                    </Link>
                </div>
            </Deferred>

            <SimplePaginator
                :entities="props.users"
                @previous="goToPrevPage"
                @next="goToNextPage"
            />
        </main>
    </div>
</template>
