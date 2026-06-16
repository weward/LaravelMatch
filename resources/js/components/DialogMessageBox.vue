<script setup>
import { MessageCircle } from '@lucide/vue';
import Button from './ui/button/Button.vue';
import Dialog from './ui/dialog/Dialog.vue';
import DialogTrigger from './ui/dialog/DialogTrigger.vue';
import DialogContent from './ui/dialog/DialogContent.vue';
import DialogHeader from './ui/dialog/DialogHeader.vue';
import DialogTitle from './ui/dialog/DialogTitle.vue';
import DialogDescription from './ui/dialog/DialogDescription.vue';
import Textarea from './ui/textarea/Textarea.vue';
import DialogFooter from './ui/dialog/DialogFooter.vue';
import DialogClose from './ui/dialog/DialogClose.vue';
import { useHttp } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import profiles from '@/routes/profiles/index.js';
import InputError from './InputError.vue';

const props = defineProps(['user']);

const form = useHttp({
    content: '',
});

const statusMessage = ref('');
const sent = ref(false);

const routeSendMessage = computed(() => profiles.sendmessage({ user: props.user.id }).url);

const send = () => {
    form.post(routeSendMessage.value, {
        onSuccess: (res) => {
            statusMessage.value = res.message;
            sent.value = true;
            form.reset();
        },
        onError: (res) => (statusMessage.value = res.message),
    });
};
</script>

<template>
    <Dialog>
        <DialogTrigger asChild>
            <Button :disabled="sent" size="lg" class="mt-8 cursor-pointer gap-2">
                <MessageCircle class="h-4 w-4" />
                Send a message
            </Button>
        </DialogTrigger>
        <DialogContent>
            <DialogHeader>
                <DialogTitle class="font-display text-2xl"> Message {{ user.name }} </DialogTitle>
                <DialogDescription> Break the ice with a quick hello... </DialogDescription>
            </DialogHeader>

            <p v-if="statusMessage" class="py-4 text-center text-sm text-muted-foreground">
                {{ statusMessage }}
            </p>
            <div v-if="!sent" class="">
                <Textarea
                    v-model="form.content"
                    :placeholder="`Hey ${user.name}, I noticed we both love...`"
                    rows="5"
                    @keyup.enter="() => send()"
                    class="mb-1"
                />

                <InputError :message="form.errors.content" class="w-full !text-xs text-primary" />
            </div>

            <DialogFooter>
                <DialogClose>
                    <Button v-if="sent"> Close </Button>
                </DialogClose>

                <Button v-if="!sent" @click="() => send()" :disabled="!form.content.trim()">
                    Send
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
