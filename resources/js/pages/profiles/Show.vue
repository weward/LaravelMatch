<script setup>
import DialogMessageBox from '@/components/DialogMessageBox.vue';
import ProfileImagePlaceholder from '@/components/profiles/ProfileImagePlaceholder.vue';
import Button from '@/components/ui/button/Button.vue';
import { edit } from '@/routes/profile';
import profiles from '@/routes/profiles';
import { Link, usePage } from '@inertiajs/vue3';
import { ArrowLeft, EditIcon } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps(['user']);

const page = usePage();
const authUser = computed(() => page.props.auth.user);
const isOwnProfile = computed(() => authUser.value.id == props.user.id);
</script>

<template>
    <main class="mx-auto max-w-4xl px-4 py-8">
        <div class="mb-6 flex items-center justify-between">
            <Link
                :href="profiles.index()"
                class="block inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground"
            >
                <ArrowLeft class="h-4 w-4" /> Back
            </Link>

            <Button v-if="isOwnProfile" variant="default" class="" asChild>
                <Link :href="edit()" class="block cursor-pointer" prefetch>
                    <EditIcon class="mr-2 h-4 w-4" />
                    Edit Profile
                </Link>
            </Button>
        </div>

        <div v-if="isOwnProfile" class="mb-6 w-full rounded-lg bg-muted/60 p-4">
            <p class="text-center text-sm text-foreground">This is a preview of your own profile</p>
        </div>

        <div class="grid gap-8 md:grid-cols-[2fr_3fr]">
            <div class="overflow-hidden rounded-2xl bg-muted">
                <img
                    v-if="user.profile?.profile_image_url"
                    :src="user.profile?.profile_image_url"
                    :alt="user.name"
                    class="aspect-[3/4] w-full object-cover"
                />

                <ProfileImagePlaceholder v-if="!user.profile?.profile_image_url" variant="grid" />
            </div>

            <div class="flex flex-col">
                <h1 class="font-display text-4xl font-semibold">
                    {{ user.name }}, {{ user.profile?.age }}
                </h1>

                <p class="mt-6 leading-relaxed text-foreground/90">
                    {{ user.profile?.bio }}
                </p>

                <DialogMessageBox v-if="!isOwnProfile" :user="user" />
            </div>
        </div>
    </main>
</template>
