<script setup>
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
  items: Array, // simple array prop like your original student version
});

const page = usePage();
</script>

<template>
  <div class="flex flex-col">
    <div v-for="item in items" :key="item.title">
      <!-- Inertia Link for SPA navigation -->
      <Link
        :href="item.href"
        class="flex items-center gap-2 p-2 rounded hover:bg-gray-200 w-full"
        :class="{
          'bg-gray-300 font-semibold': page.url.startsWith(item.href)
        }"
      >
        <!-- Render icon if exists -->
        <component :is="item.icon" v-if="item.icon" class="w-4 h-4" />
        <span>{{ item.title }}</span>
      </Link>
    </div>
  </div>
</template>
