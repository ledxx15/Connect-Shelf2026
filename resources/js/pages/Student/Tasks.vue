<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
</script>

<template>
  <AppLayout>
    <section class="min-h-[60vh] flex flex-col justify-center items-center text-center px-4">
      <h1 class="text-4xl font-bold mb-4">Welcome to Your Page</h1>
      <p class="max-w-xl text-gray-600 mb-6">
        This is an example content inside the AppLayout. You can replace this with your actual page content.
      </p>
      <button
        type="button"
        class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition"
      >
        Click Me
      </button>
    </section>
  </AppLayout>
</template>
