<script setup>
import ProfileImagePlaceholder from '@/components/profiles/ProfileImagePlaceholder.vue';
import Button from '@/components/ui/button/Button.vue';
import { computed } from 'vue';

const props = defineProps(['entity']);

const emit = defineEmits(['activate']);

const contact = computed(() => props.entity.contact);
const timestamp = computed(() => props.entity.timestamp);

const setActive = () => {
    emit('activate');
};
</script>

<template>
    <li>
        <Button
            @click="() => setActive()"
            variant="link"
            class="flex h-[72px] w-full cursor-pointer items-center gap-4 py-4 text-left transition hover:bg-muted/60"
        >
            <img
                v-if="contact.profile?.profile_image_url"
                :src="contact.profile?.profile_image_url"
                :alt="contact.name"
                class="h-14 w-14 flex-none rounded-full object-cover"
            />

            <ProfileImagePlaceholder
                v-if="!contact.profile?.profile_image_url"
                variant="row"
                class="!h-14 !w-14"
            />

            <div class="min-w-0 flex-1">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="font-medium">
                        {{ contact.name }}, {{ contact.profile?.age }}
                    </span>
                    <span class="flex-none text-[12px] text-muted-foreground">
                        {{ timestamp }}
                    </span>
                </div>
                <p class="truncate text-sm text-muted-foreground">
                    {{ contact.profile?.bio }}
                </p>
            </div>
        </Button>
    </li>
</template>
