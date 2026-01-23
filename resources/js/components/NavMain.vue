<script setup>
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    items: Array
});

const page = usePage();
</script>

<template>
    <div>
        <div v-for="item in items" :key="item.title">
            <Link
                :href="item.href"
                class="flex gap-2 items-center p-2 rounded hover:bg-gray-200"
                :class="{
                    'bg-gray-300 font-semibold':
                        page.url.startsWith(item.href)
                }"
            >
                <component :is="item.icon" class="w-4 h-4" />
                {{ item.title }}
            </Link>
            
        </div>
    </div>
</template>
