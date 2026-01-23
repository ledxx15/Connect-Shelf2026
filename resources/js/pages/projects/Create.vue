<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
    colleges: Array<{ id: number; name: string }>;
    departments: Array<{ id: number; name: string; college_id: number }>;
}>();

const form = useForm({
    title: '',
    abstract: '',
    keywords: '',
    project_type: '',
    researchers: '',
    department_id: '',
    college_id: '',
    academic_year: '',
    start_date: '',
    end_date: '',
    status: 'Ongoing',
});

const submit = () => {
    // Updated route name here
    form.post(route('student.projects.store'));
};
</script>

<template>
    <Head title="Create Project" />

    <div class="p-6 max-w-4xl mx-auto space-y-4">
        <h1 class="text-xl font-bold">Create New Project</h1>

        <form @submit.prevent="submit" class="space-y-4">

            <!-- Title -->
            <div>
                <label class="font-medium">Title</label>
                <input v-model="form.title" type="text" class="border px-2 py-1 w-full" />
                <div v-if="form.errors.title" class="text-red-500 text-sm">{{ form.errors.title }}</div>
            </div>

            <!-- Abstract -->
            <div>
                <label class="font-medium">Abstract</label>
                <textarea v-model="form.abstract" class="border px-2 py-1 w-full"></textarea>
                <div v-if="form.errors.abstract" class="text-red-500 text-sm">{{ form.errors.abstract }}</div>
            </div>

            <!-- Keywords -->
            <div>
                <label class="font-medium">Keywords</label>
                <input v-model="form.keywords" type="text" class="border px-2 py-1 w-full" />
            </div>

            <!-- Project Type -->
            <div>
                <label class="font-medium">Project Type</label>
                <select v-model="form.project_type" class="border px-2 py-1 w-full">
                    <option value="">Select</option>
                    <option value="Thesis">Thesis</option>
                    <option value="Capstone">Capstone</option>
                </select>
                <div v-if="form.errors.project_type" class="text-red-500 text-sm">{{ form.errors.project_type }}</div>
            </div>

            <!-- Researchers -->
            <div>
                <label class="font-medium">Researchers</label>
                <input v-model="form.researchers" type="text" class="border px-2 py-1 w-full" />
                <div v-if="form.errors.researchers" class="text-red-500 text-sm">{{ form.errors.researchers }}</div>
            </div>

            <!-- College -->
            <div>
                <label class="font-medium">College</label>
                <select v-model="form.college_id" class="border px-2 py-1 w-full">
                    <option value="">Select College</option>
                    <option v-for="c in props.colleges" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
                <div v-if="form.errors.college_id" class="text-red-500 text-sm">{{ form.errors.college_id }}</div>
            </div>

            <!-- Department -->
            <div>
                <label class="font-medium">Department</label>
                <select v-model="form.department_id" class="border px-2 py-1 w-full">
                    <option value="">Select Department</option>
                    <option
                        v-for="d in props.departments"
                        :key="d.id"
                        :value="d.id"
                    >
                        {{ d.name }}
                    </option>
                </select>
                <div v-if="form.errors.department_id" class="text-red-500 text-sm">{{ form.errors.department_id }}</div>
            </div>

            <!-- Academic Year -->
            <div>
                <label class="font-medium">Academic Year</label>
                <input v-model="form.academic_year" type="text" placeholder="e.g. 2024-2025" class="border px-2 py-1 w-full" />
                <div v-if="form.errors.academic_year" class="text-red-500 text-sm">{{ form.errors.academic_year }}</div>
            </div>

            <!-- Start / End Dates -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="font-medium">Start Date</label>
                    <input v-model="form.start_date" type="date" class="border px-2 py-1 w-full" />
                </div>
                <div>
                    <label class="font-medium">End Date</label>
                    <input v-model="form.end_date" type="date" class="border px-2 py-1 w-full" />
                </div>
            </div>

            <!-- Status -->
            <div>
                <label class="font-medium">Status</label>
                <select v-model="form.status" class="border px-2 py-1 w-full">
                    <option value="Ongoing">Ongoing</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <!-- Submit -->
            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Saving...' : 'Create Project' }}
            </button>

        </form>
    </div>
</template>
