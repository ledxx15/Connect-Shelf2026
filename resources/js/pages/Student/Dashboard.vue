<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { computed } from 'vue';

const props = defineProps<{
    projects: Array<{
      id: number;
      title: string;
      abstract: string;
    }>;
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Student Dashboard',
        href: '/dashboard',
    },
];



// Navigate to create project page
function goToCreateProject() {
    router.visit(route('projects.create'));
}

const hasProjects = computed(() => props.projects.length > 0);
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">

            <template v-if="!hasProjects">
                <!-- Show button if no projects -->
                <div class="flex justify-center items-center my-6">
                    <button 
                        type="button" 
                        class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                        @click="goToCreateProject"
                    >
                        Create Project
                    </button>
                </div>
            </template>

            <template v-else>
                <!-- Show projects grid if projects exist -->
                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div
                      v-for="project in props.projects"
                      :key="project.id"
                      class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border p-4"
                    >
                        <h3 class="font-semibold text-lg">{{ project.title }}</h3>
                        <p class="mt-2 text-sm">{{ project.abstract }}</p>
                        <!-- Add more project info here -->
                    </div>
                </div>
            </template>

        </div>
    </AppLayout>
</template>
