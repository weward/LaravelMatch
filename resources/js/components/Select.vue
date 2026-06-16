<script setup>
import { CheckIcon, ChevronDownIcon, ChevronUpIcon } from '@lucide/vue';
import SelectTrigger from './ui/select/SelectTrigger.vue';
import SelectValue from './ui/select/SelectValue.vue';
import { SelectItemIndicator, SelectPortal, SelectRoot, SelectViewport } from 'reka-ui';
import SelectContent from './ui/select/SelectContent.vue';
import SelectScrollUpButton from './ui/select/SelectScrollUpButton.vue';
import SelectGroup from './ui/select/SelectGroup.vue';
import SelectItem from './ui/select/SelectItem.vue';
import SelectItemText from './ui/select/SelectItemText.vue';
import SelectScrollDownButton from './ui/select/SelectScrollDownButton.vue';
import { onMounted, ref, watch } from 'vue';

const props = defineProps(['options']);

const availableOptions = ref([]);

watch(
    () => props.options,
    (updatedValue) => (availableOptions.value = updatedValue),
);

onMounted(() => (availableOptions.value = props.options));
</script>
<template>
    <SelectRoot>
        <SelectTrigger
            class="data-[placeholder]:text-green9 inline-flex h-[35px] w-full min-w-[160px] items-center justify-between gap-[5px] rounded-lg border !bg-transparent bg-white px-[15px] text-xs leading-none shadow-sm outline-none hover:bg-stone-50 focus:shadow-[0_0_0_2px] focus:shadow-black"
            aria-label="Customise options"
        >
            <SelectValue placeholder="Select an option..." />
        </SelectTrigger>

        <SelectPortal>
            <SelectContent
                class="data-[side=top]:animate-slideDownAndFade data-[side=right]:animate-slideLeftAndFade data-[side=bottom]:animate-slideUpAndFade data-[side=left]:animate-slideRightAndFade z-[100] min-w-[160px] rounded-lg border bg-white shadow-sm will-change-[opacity,transform]"
                :side-offset="5"
            >
                <SelectScrollUpButton
                    class="flex h-[25px] cursor-default items-center justify-center bg-white"
                >
                    <ChevronUpIcon />
                </SelectScrollUpButton>

                <SelectViewport class="p-[5px]">
                    <SelectGroup>
                        <SelectItem
                            v-for="(option, index) in availableOptions"
                            :key="index"
                            class="relative flex h-[25px] items-center rounded-[3px] pr-[35px] pl-[25px] text-xs leading-none select-none data-[disabled]:pointer-events-none data-[highlighted]:outline-none"
                            :value="option"
                        >
                            <SelectItemIndicator
                                class="absolute left-0 inline-flex w-[25px] items-center justify-center"
                            >
                                <CheckIcon />
                            </SelectItemIndicator>
                            <SelectItemText>
                                {{ option }}
                            </SelectItemText>
                        </SelectItem>
                    </SelectGroup>
                </SelectViewport>

                <SelectScrollDownButton
                    class="flex h-[25px] cursor-default items-center justify-center bg-white"
                >
                    <ChevronDownIcon />
                </SelectScrollDownButton>
            </SelectContent>
        </SelectPortal>
    </SelectRoot>
</template>
