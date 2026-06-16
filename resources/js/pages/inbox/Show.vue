<script setup>
import ChatBox from '@/components/inbox/messaging/ChatBox.vue';

const props = defineProps(['entity']);
</script>

<template>
    <main class="mx-auto max-w-3xl px-4 py-8">
        <h1 class="mb-6 font-display text-4xl font-semibold">Messages</h1>

        <ChatBox :entity="entity" />
    </main>
</template>
