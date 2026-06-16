<script setup>
import InputError from '@/components/InputError.vue';
import Button from '@/components/ui/button/Button.vue';
import Input from '@/components/ui/input/Input.vue';
import messages from '@/routes/inbox/messages';
import { useHttp } from '@inertiajs/vue3';
import { Send } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps(['entity']);

const emit = defineEmits(['submitted']);

const routeSubmit = computed(() => messages.store({ inbox: props.entity }).url);

const form = useHttp({
    content: '',
});

const submit = () => {
    form.post(routeSubmit.value, {
        onSuccess: (res) => emit('submitted', res.message),
    });

    form.content = '';
};
</script>

<template>
    <div class="flex w-full justify-center">
        <InputError
            :message="form.errors.content"
            class="pb-4 text-center text-primary"
        />
    </div>
    <div class="flex items-center gap-2 border-t border-border p-3">
        <Input
            v-model="form.content"
            placeholder="Type a message..."
            @keyup.enter="() => submit()"
        />
        <Button
            type="button"
            size="icon"
            :disabled="!form.content.trim()"
            @click="() => submit()"
        >
            <Send class="h-4 w-4" />
        </Button>
    </div>
</template>
