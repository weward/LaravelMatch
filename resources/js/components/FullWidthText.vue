<script setup>
const props = defineProps(['text']);
</script>

<template>
    <div class="w-full py-10 text-center text-sm text-muted-foreground">
        {{ props.text }}

        <slot />
    </div>
</template>
