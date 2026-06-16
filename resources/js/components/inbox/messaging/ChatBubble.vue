<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps(['message']);

const page = usePage();

const authUser = computed(() => page.props.auth.user);
const isRecipient = computed(() => authUser.value.id != props.message.sender_id);
const messageElemId = computed(() => `msg-${props.message.id}`);
</script>

<template>
    <div
        :id="messageElemId"
        :class="[
            'mb-2 flex',
            {
                'justify-end': !isRecipient,
                'justify-start': isRecipient,
            },
        ]"
    >
        <div
            :class="[
                'max-w-[75%] rounded-2xl px-4 py-2 text-sm',
                {
                    'bg-primary text-primary-foreground': !isRecipient,
                    'bg-muted text-foreground': isRecipient,
                },
            ]"
        >
            <p>{{ props.message.content }}</p>
            <p
                :class="[
                    'mt-1 flex text-xs',
                    {
                        'justify-end text-primary-foreground/70': !isRecipient,
                        'justify-start text-muted-foreground': isRecipient,
                    },
                ]"
            >
                {{ message.timestamp }}
            </p>
        </div>
    </div>
</template>
