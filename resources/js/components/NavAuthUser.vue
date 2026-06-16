<script setup>
import { User } from '@lucide/vue';
import Button from './ui/button/Button.vue';
import DropdownMenu from './ui/dropdown-menu/DropdownMenu.vue';
import DropdownMenuTrigger from './ui/dropdown-menu/DropdownMenuTrigger.vue';
import DropdownMenuContent from './ui/dropdown-menu/DropdownMenuContent.vue';
import UserMenuContent from './UserMenuContent.vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();

const user = computed(() => page.props.auth?.user);
</script>

<template>
    <DropdownMenu v-if="user" class="cursor-pointer">
        <DropdownMenuTrigger as-child>
            <Button variant="outline" class="cursor-pointer">
                <User v-if="!profileImageUrl" />
            </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent class="w-56" align="start">
            <UserMenuContent :user="user" />
        </DropdownMenuContent>
    </DropdownMenu>
</template>
