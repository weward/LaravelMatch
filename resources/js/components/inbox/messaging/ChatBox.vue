<script setup>
import { ArrowLeft } from '@lucide/vue';
import Button from '@/components/ui/button/Button.vue';
import ChatBubble from '@/components/inbox/messaging/ChatBubble.vue';
import ChatFeed from '@/components/inbox/messaging/ChatFeed.vue';
import ChatInputForm from './ChatInputForm.vue';
import { Link, useHttp, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import inbox from '@/routes/inbox/index.js';
import ProfileImagePlaceholder from '@/components/profiles/ProfileImagePlaceholder.vue';
import profiles from '@/routes/profiles/index.js';

const props = defineProps(['entity']);
const http = useHttp();
const emit = defineEmits(['close']);

const messages = ref(null);
const isLoading = ref(true);

const routeInboxShow = computed(
    () => inbox.show({ inbox: props.entity.id }).url,
);
// The contact you are conversing with
const contact = computed(() => props.entity.contact);

const chatFeedScrollToBottom = () => {
    setTimeout(() => {
        const messageElements = document.querySelectorAll('[id^="msg-"]');
        const lastBubbleElement = messageElements[messageElements.length - 1];
        lastBubbleElement.scrollIntoView({ behavior: 'smooth', block: 'end' });
    }, 50);
};

const appendMessage = (message) => {
    messages.value?.push(message);
    chatFeedScrollToBottom();
};

const loadInbox = () => {
    messages.value = null;
    isLoading.value = true;

    http.get(routeInboxShow.value, {
        onSuccess: (res) => {
            // hydrate
            messages.value = res.inbox.messages;
            isLoading.value = false;
            chatFeedScrollToBottom();
        },
    });
};

const close = () => emit('close');

onMounted(() => {
    loadInbox();
});
</script>

<template>
    <div
        class="flex min-h-0 flex-1 flex-col overflow-hidden rounded-xl border border-border bg-card"
    >
        <div class="flex items-center gap-3 border-b border-border p-4">
            <Button variant="ghost" size="icon" @click="() => close()">
                <ArrowLeft class="h-4 w-4" />
            </Button>
            <Link :href="profiles.show({ user: contact.id })">
                <div class="flex items-center gap-2">
                    <img
                        v-if="contact.profile?.profile_image_url"
                        :src="contact.profile?.profile_image_url"
                        :alt="contact.name"
                        class="h-10 w-10 rounded-full object-cover"
                    />

                    <ProfileImagePlaceholder
                        v-if="!contact.profile?.profile_image_url"
                        variant="row"
                        class="!h-10 !w-10 !rounded-full"
                    />

                    <div>
                        <p class="font-medium">
                            {{ contact.name }}, {{ contact.profile?.age }}
                        </p>
                    </div>
                </div>
            </Link>
        </div>

        <ChatFeed :loading="isLoading">
            <ChatBubble
                v-for="message in messages"
                :key="message.id"
                :message="message"
            />
        </ChatFeed>

        <ChatInputForm :entity="entity" @submitted="appendMessage" />
    </div>
</template>
