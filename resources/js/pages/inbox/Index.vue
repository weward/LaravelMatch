<script setup>
import { ref } from 'vue';
import InboxList from '@/components/inbox/list/InboxList.vue';
import InboxListItem from '@/components/inbox/list/InboxListItem.vue';
import ChatBox from '@/components/inbox/messaging/ChatBox.vue';
import PageHeading from '@/components/PageHeading.vue';
import FullWidthText from '@/components/FullWidthText.vue';

const props = defineProps(['entities']);

const activeEntity = ref(null);

const setActiveEntity = (entity) => {
    activeEntity.value = entity;
};
</script>

<template>
    <main
        class="mx-auto flex h-[calc(100vh-65px)] max-h-[calc(100vh-65px)] max-w-6xl flex-1 flex-col overflow-hidden px-4 py-8"
    >
        <div v-if="!activeEntity" class="">
            <PageHeading title="Inbox" class="mb-6" />

            <InboxList>
                <InboxListItem
                    v-for="entity in entities"
                    :key="entity.id"
                    :entity="entity"
                    @activate="() => setActiveEntity(entity)"
                />
            </InboxList>
        </div>

        <FullWidthText v-if="!entities?.length" text="No Messages." />

        <ChatBox v-if="activeEntity" :entity="activeEntity" @close="() => setActiveEntity(null)" />
    </main>
</template>
