<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { EyeIcon, Heart, Inbox, LogOut, Menu, Settings, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import NavAuthUser from '@/components/NavAuthUser.vue';
import Button from '@/components/ui/button/Button.vue';
import { login, logout, register } from '@/routes';
import inbox from '@/routes/inbox';
import profiles from '@/routes/profiles';
import UserMenuContent from './UserMenuContent.vue';
import { edit } from '@/routes/profile';

const page = usePage();
const user = computed(() => page.props.auth?.user);

// Mobile menu state
const isMobileMenuOpen = ref(false);

// Close menu when route changes
const toggleMenu = () => {
    isMobileMenuOpen.value = !isMobileMenuOpen.value;
};

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <header
        class="sticky top-0 z-40 shrink-0 border-b border-border/60 bg-background/80 backdrop-blur"
    >
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
            <Link :href="profiles.index()" class="flex items-center gap-2">
                <Heart class="h-6 w-6 fill-primary text-primary" />
                <span class="font-display text-2xl font-semibold tracking-tight">
                    LaravelMatch
                </span>
            </Link>

            <!-- Desktop -->
            <nav class="hidden md:block">
                <!-- Guest Links -->
                <div v-if="!user" class="flex items-center gap-2">
                    <Button asChild variant="ghost" size="sm">
                        <Link :href="login()">Login</Link>
                    </Button>
                    <Button asChild size="sm">
                        <Link :href="register()">Join</Link>
                    </Button>
                </div>

                <!-- Auth Links -->
                <div v-if="user" class="flex items-center gap-2">
                    <Button asChild size="sm">
                        <Link :href="profiles.index()">Discover</Link>
                    </Button>
                    <Button asChild variant="ghost" size="sm">
                        <Link :href="inbox.index()">
                            <Inbox class="mr-1 h-4 w-4" />
                            <span>Inbox</span>
                        </Link>
                    </Button>
                    <NavAuthUser />
                </div>
            </nav>

            <!-- Mobile hamburger button -->
            <div class="md:hidden">
                <Button variant="ghost" size="icon" @click="toggleMenu">
                    <X v-if="isMobileMenuOpen" class="h-6 w-6" />
                    <Menu v-else class="h-6 w-6" />
                </Button>
            </div>
        </div>

        <!-- Mobile navigation menu -->
        <div
            v-if="isMobileMenuOpen"
            class="border-t border-border/60 bg-background px-4 py-4 shadow-lg md:hidden"
        >
            <!-- Guest menu -->
            <div v-if="!user" class="flex flex-col gap-2">
                <Button asChild variant="ghost" class="w-full justify-start" @click="toggleMenu">
                    <Link :href="login()">Login</Link>
                </Button>
                <Button asChild class="w-full justify-start" @click="toggleMenu">
                    <Link :href="register()">Join</Link>
                </Button>
            </div>

            <!-- Auth menu -->
            <div v-if="user" class="flex flex-col gap-3">
                <div class="flex w-full items-center justify-between px-2 py-1">
                    <ul class="flex w-full flex-col gap-3">
                        <li>
                            <Link
                                :href="profiles.index()"
                                class="flex w-full items-center"
                                @click="toggleMenu"
                            >
                                <Heart class="mr-2 h-4 w-4" />
                                Discover</Link
                            >
                        </li>
                        <li>
                            <Link
                                :href="inbox.index()"
                                class="flex w-full items-center"
                                @click="toggleMenu"
                            >
                                <Inbox class="mr-2 h-4 w-4" />
                                <span>Inbox</span>
                            </Link>
                        </li>
                        <li>
                            <Link
                                :href="profiles.show({ user: user.id })"
                                class="block flex w-full cursor-pointer items-center"
                                @click="toggleMenu"
                            >
                                <EyeIcon class="mr-2 h-4 w-4" />
                                Preview Profile
                            </Link>
                        </li>
                        <li>
                            <Link
                                class="block flex w-full cursor-pointer items-center"
                                :href="edit()"
                                prefetch
                            >
                                <Settings class="mr-2 h-4 w-4" />
                                Settings
                            </Link>
                        </li>
                        <li>
                            <hr class="w-full" />
                        </li>
                        <li>
                            <Link
                                class="block flex w-full cursor-pointer items-center"
                                :href="logout()"
                                @click="handleLogout"
                                as="button"
                                data-test="logout-button"
                            >
                                <LogOut class="mr-2 h-4 w-4" />
                                Log out
                            </Link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
</template>
