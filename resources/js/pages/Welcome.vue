<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import PageHeading from '@/components/PageHeading.vue';
import Button from '@/components/ui/button/Button.vue';
import { register } from '@/routes';
import { Heart } from '@lucide/vue';
</script>

<template>
    <Head title="Welcome">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>
    <div class="flex h-[calc(100vh-65px)] flex-col items-center">
        <div
            class="flex h-full w-full items-center justify-center py-4 opacity-100 transition-opacity duration-750 lg:grow starting:opacity-0"
        >
            <main
                class="flex h-full w-full max-w-[335px] flex-col-reverse overflow-hidden rounded-lg md:h-auto lg:max-w-4xl lg:flex-row"
            >
                <div
                    class="flex flex-1 flex-col justify-between rounded-br-lg rounded-bl-lg bg-white p-6 pb-12 text-[13px] leading-[20px] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] lg:rounded-tl-lg lg:rounded-br-none lg:px-20 lg:py-10 dark:bg-[#161615] dark:text-[#EDEDEC] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]"
                >
                    <div class="pb-10 text-center">
                        <PageHeading title="Disccover" class="pb-4 sm:text-5xl" />
                        <p class="mb-2 text-[#706f6c] dark:text-[#A1A09A]">
                            Lorem ipsum dolor sit amet consectetur, adipisicing elit. Repellat,
                            ducimus!
                            <br />
                            Eaque, accusantium officiis doloribus unde optio.
                        </p>
                    </div>

                    <div class="">
                        <Button asChild variant="default" class="h-12 w-full px-6">
                            <Link :href="register()">
                                <Heart class="fill-white" />
                                JOIN
                            </Link>
                        </Button>
                    </div>
                </div>
                <div
                    class="relative -mb-px aspect-[335/364] w-full shrink-0 overflow-hidden rounded-t-lg bg-[#fff2f2] lg:mb-0 lg:-ml-px lg:aspect-auto lg:w-[438px] lg:rounded-t-none lg:rounded-r-lg dark:bg-[#1D0002]"
                ></div>
            </main>
        </div>
        <div class="hidden h-14.5 lg:block"></div>
    </div>
</template>
