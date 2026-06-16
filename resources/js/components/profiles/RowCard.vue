<script setup>
import Card from '@/components/ui/card/Card.vue';
import { User2Icon } from '@lucide/vue';
import { computed } from 'vue';
import ProfileImagePlaceholder from './ProfileImagePlaceholder.vue';

const props = defineProps(['user']);

const bioExerpt = computed(() => props.user.profile?.bio?.slice(0, 240) ?? '');
</script>

<template>
    <Card
        v-if="layout !== 'grid'"
        class="overflow-hidden py-0 transition hover:shadow-md"
    >
        <div class="flex gap-4">
            <img
                v-if="user.profile?.profile_image_url"
                :src="user.profile?.profile_image_url"
                :alt="user.name"
                class="h-32 w-28 flex-none object-cover"
            />

            <ProfileImagePlaceholder
                v-if="!user.profile?.profile_image_url"
                variant="row"
            />

            <div class="flex flex-1 flex-col justify-center py-3 pr-4">
                <h3 class="font-display text-xl font-semibold">
                    {{ user.name }}, {{ user.profile?.age }}
                </h3>
                <p class="mt-1 line-clamp-2 text-sm text-muted-foreground">
                    {{ bioExerpt }}
                </p>
            </div>
        </div>
    </Card>
</template>
