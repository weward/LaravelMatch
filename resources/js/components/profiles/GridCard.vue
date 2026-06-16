<script setup>
import Card from '@/components/ui/card/Card.vue';
import CardContent from '@/components/ui/card/CardContent.vue';
import { User2Icon } from '@lucide/vue';
import { computed } from 'vue';
import ProfileImagePlaceholder from './ProfileImagePlaceholder.vue';

const props = defineProps(['user']);
const bioExerpt = computed(() => props.user.profile?.bio?.slice(0, 120) ?? '');
</script>

<template>
    <Card class="group h-full overflow-hidden pt-0 transition hover:shadow-lg">
        <div class="aspect-[3/4] overflow-hidden bg-muted">
            <img
                v-if="user.profile?.profile_image_url"
                :src="user.profile?.profile_image_url"
                :alt="user.name"
                class="h-full w-full object-cover transition group-hover:scale-105"
            />
            <ProfileImagePlaceholder variant="grid" v-if="!user.profile?.profile_image_url" />
        </div>
        <CardContent class="space-y-1">
            <div class="flex items-baseline justify-between">
                <h3 class="font-display text-xl font-semibold">
                    {{ user.name }}, {{ user.profile?.age }}
                </h3>
            </div>
            <div class="flex items-center gap-1 text-sm text-muted-foreground">
                <p class="grow">
                    {{ bioExerpt }}
                </p>
            </div>
        </CardContent>
    </Card>
</template>
