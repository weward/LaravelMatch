<script setup>
import { Filter, HeartIcon } from '@lucide/vue';

import Button from '@/components/ui/button/Button.vue';
import Label from '@/components/ui/label/Label.vue';
import RadioGroup from '@/components/ui/radio-group/RadioGroup.vue';
import RadioGroupItem from '@/components/ui/radio-group/RadioGroupItem.vue';
import SelectContent from '@/components/ui/select/SelectContent.vue';
import SelectItem from '@/components/ui/select/SelectItem.vue';
import SelectTrigger from '@/components/ui/select/SelectTrigger.vue';
import SelectValue from '@/components/ui/select/SelectValue.vue';
import Sheet from '@/components/ui/sheet/Sheet.vue';
import SheetContent from '@/components/ui/sheet/SheetContent.vue';
import SheetHeader from '@/components/ui/sheet/SheetHeader.vue';
import SheetTitle from '@/components/ui/sheet/SheetTitle.vue';
import SheetTrigger from '@/components/ui/sheet/SheetTrigger.vue';
import { onMounted, ref, watch } from 'vue';
import Slider from '@/components/ui/slider/Slider.vue';
import Select from '@/components/ui/select/Select.vue';

const props = defineProps(['options', 'filterParams', 'layout', 'loading']);

const emit = defineEmits(['submit']);

const isLoading = ref(false);
const selectedLayout = ref(props.layout ?? 'grid');

const params = ref({
    age: [props.options?.defaultAgeMin, props.options?.defaultAgeMax],
    per_page: props.options?.defaultPerPage,
});

const filter = () => emit('submit', params.value, selectedLayout.value);
const setFilterParams = (updatedFilters) => {
    if (!updatedFilters?.length) {
        return;
    }

    params.value = {
        age: [...updatedFilters.age],
        per_page: updatedFilters.per_page,
    };
};

watch(
    () => props.filterParams,
    (updatedValue) => {
        setFilterParams(updatedValue);
    },
);

watch(
    () => props.loading,
    (updatedValue) => {
        isLoading.value = updatedValue;
    },
);

onMounted(() => {
    setFilterParams(props.filterParams);
});
</script>

<template>
    <Sheet>
        <SheetTrigger asChild>
            <Button variant="outline" class="gap-2">
                <Filter class="h-4 w-4" />
                Filters
            </Button>
        </SheetTrigger>

        <SheetContent>
            <SheetHeader>
                <SheetTitle>Filters</SheetTitle>
            </SheetHeader>

            <div class="space-y-8 px-4 pb-6">
                <div class="space-y-3">
                    <Label>Layout</Label>
                    <RadioGroup v-model="selectedLayout" class="flex gap-4">
                        <div class="flex items-center gap-2">
                            <RadioGroupItem value="grid" id="grid" />
                            <Label htmlFor="grid" class="font-normal"> Grid </Label>
                        </div>
                        <div class="flex items-center gap-2">
                            <RadioGroupItem value="rows" id="rows" />
                            <Label htmlFor="rows" class="font-normal"> Rows </Label>
                        </div>
                    </RadioGroup>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <Label>Range</Label>
                        <span class="text-sm text-muted-foreground">
                            {{ params.age[0] }} –
                            {{ params.age[1] }}
                        </span>
                    </div>

                    <Slider :min="18" :max="100" :step="1" v-model="params.age" name="age" />
                </div>

                <div class="space-y-3">
                    <Label>Results per page</Label>
                    <Select v-model="params.per_page">
                        <SelectTrigger>
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="itemsCount in props.options.perPageOptions"
                                :key="itemsCount"
                                :value="itemsCount"
                            >
                                {{ itemsCount }}
                            </SelectItem>
                        </SelectContent>
                    </Select>
                </div>

                <div class="">
                    <Button
                        variant="default"
                        :disabled="isLoading"
                        @click="() => filter()"
                        class="cursor-pointer"
                    >
                        <HeartIcon class="" />
                        <span v-if="isLoading">Discovering...</span>
                        <span v-if="!isLoading">Find a match</span>
                    </Button>
                </div>
            </div>
        </SheetContent>
    </Sheet>
</template>
