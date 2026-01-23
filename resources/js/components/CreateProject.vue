<script setup lang="ts">
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { AlertCircle, ArrowRight, Plus, Target, X, FileText } from 'lucide-vue-next';

// Steps and loading state
const step = ref(1);
const isLoading = ref(false);

// Form data
const formData = ref({
    title: '',
    project_type: '',
    college_id: 1, // CCIS hardcoded
    department_id: null as number | null,
    academic_year: '',
    abstract: '',
    keywords: '',
    researchers: [''],
    start_date: '',
});

// Project types
const projectTypes = ['Thesis', 'Capstone'];

// Colleges & departments
const colleges = [{ id: 1, name: 'CCIS' }];
const departments = [
    { id: 1, name: 'IT', college_id: 1 },
    { id: 2, name: 'ComSci', college_id: 1 },
];

// Add/remove researchers
const addResearcher = () => formData.value.researchers.push('');
const removeResearcher = (index: number) => {
    if (formData.value.researchers.length > 1) formData.value.researchers.splice(index, 1);
};

// Step validation
const isStepValid = () => {
    if (step.value === 1)
        return formData.value.title &&
               formData.value.project_type &&
               formData.value.department_id &&
               formData.value.academic_year;

    if (step.value === 2)
        return formData.value.abstract && formData.value.keywords;

    if (step.value === 3)
        return formData.value.researchers.filter(m => m.trim()).length > 0;

    if (step.value === 4)
        return formData.value.start_date;

    return true;
};

// Emit event to parent on project creation
const emit = defineEmits<{
    (e: 'project-created'): void
}>();

// Handle submit
const handleSubmit = () => {
    if (!isStepValid()) {
        alert('Please complete all fields!');
        return;
    }

    isLoading.value = true;

    router.post('/projects', {
        ...formData.value,
        researchers: formData.value.researchers.filter(m => m.trim())
    }, {
        onSuccess: () => {
            isLoading.value = false;
            emit('project-created'); // notify parent
        },
        onError: () => {
            isLoading.value = false;
            alert('Failed to create project. Try again.');
        }
    });
};
</script>

<template>
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <div class="mx-auto max-w-5xl px-6 py-12">

        <!-- Welcome Banner -->
        <div class="mb-8 rounded-3xl bg-gradient-to-br from-[#0C4B05] to-[#0C4B05]/80 p-8 text-white shadow-xl">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <h2 class="mb-3 text-3xl">Welcome to Connect-Shelf! 👋</h2>
                    <p class="mb-4 text-lg text-white/90">
                        Let's get you started by creating your first project. This will unlock your full dashboard and enable you to collaborate
                        with your adviser.
                    </p>
                    <div class="flex items-center gap-2 text-[#FFCD00]">
                        <AlertCircle class="h-5 w-5" />
                        <span class="text-sm">Complete all steps to activate your dashboard</span>
                    </div>
                </div>
                <div class="flex h-32 w-32 items-center justify-center rounded-2xl bg-[#FFCD00]/20">
                    <FileText class="h-16 w-16 text-[#FFCD00]" />
                </div>
            </div>
        </div>

        <!-- Form Steps (STEP 1-4) -->
        <div class="rounded-2xl border border-gray-100 bg-white p-8 shadow-md">

            <!-- STEP 1 -->
            <div v-if="step === 1" class="space-y-6">
                <h3 class="text-2xl text-[#0C4B05]">Project Information</h3>
                <p class="text-gray-600">Tell us about your research project</p>

                <div>
                    <label class="mb-2 block text-sm text-gray-700">Project Title *</label>
                    <input v-model="formData.title" type="text" placeholder="Enter your project title"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]" />
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="mb-2 block text-sm text-gray-700">Project Type *</label>
                        <select v-model="formData.project_type"
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]">
                            <option value="">Select type</option>
                            <option v-for="type in projectTypes" :key="type" :value="type">{{ type }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm text-gray-700">Academic Year *</label>
                        <input v-model="formData.academic_year" type="text" placeholder="e.g. 2024-2025" maxlength="10"
                            class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]" />
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="mb-2 block text-sm text-gray-700">College *</label>
                        <select v-model="formData.college_id" disabled class="w-full rounded-xl border border-gray-300 bg-gray-100 px-4 py-3">
                            <option :value="1">CCIS</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm text-gray-700">Department *</label>
                        <select v-model="formData.department_id" class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3">
                            <option :value="null" disabled>Select Department</option>
                            <option v-for="dept in departments" :key="dept.id" :value="dept.id">{{ dept.name }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- STEP 2 -->
            <div v-if="step === 2" class="space-y-6">
                <h3 class="text-2xl text-[#0C4B05]">Project Abstract</h3>
                <p class="text-gray-600">Provide details about your research</p>

                <div>
                    <label class="mb-2 block text-sm text-gray-700">Abstract *</label>
                    <textarea v-model="formData.abstract" rows="8"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]"/>
                </div>

                <div>
                    <label class="mb-2 block text-sm text-gray-700">Keywords *</label>
                    <input v-model="formData.keywords" type="text" maxlength="250"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]" />
                </div>
            </div>

            <!-- STEP 3 -->
            <div v-if="step === 3" class="space-y-6">
                <h3 class="text-2xl text-[#0C4B05]">Researchers</h3>
                <p class="text-gray-600">Add all researchers involved in this project</p>

                <div class="space-y-3">
                    <div v-for="(researcher, index) in formData.researchers" :key="index" class="flex gap-2">
                        <input v-model="formData.researchers[index]" type="text" :placeholder="`Researcher ${index+1} (Full Name)`"
                            class="flex-1 rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]" />
                        <button v-if="formData.researchers.length > 1" @click="removeResearcher(index)" class="p-3 text-red-500 hover:bg-red-50 rounded-xl">
                            <X class="h-5 w-5" />
                        </button>
                    </div>
                    <button @click="addResearcher" class="flex items-center gap-2 px-4 py-2 rounded-xl text-[#0C4B05] hover:bg-[#FFCD00]/10">
                        <Plus class="h-4 w-4" /> Add Researcher
                    </button>
                </div>
            </div>

            <!-- STEP 4 -->
            <div v-if="step === 4" class="space-y-6">
                <h3 class="text-2xl text-[#0C4B05]">Project Timeline</h3>
                <p class="text-gray-600">Set the start date for your project</p>

                <div>
                    <label class="mb-2 text-sm text-gray-700 block">Start Date *</label>
                    <input type="date" v-model="formData.start_date"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-[#FFCD00]" />
                </div>

                <div class="rounded-xl border-2 border-[#FFCD00] bg-[#FFCD00]/10 p-6 space-y-3">
                    <h4 class="text-lg font-semibold text-[#0C4B05] mb-4">Review Your Information</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Title</p>
                            <p class="font-medium">{{ formData.title || 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Type</p>
                            <p class="font-medium">{{ formData.project_type || 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Academic Year</p>
                            <p class="font-medium">{{ formData.academic_year || 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Researchers</p>
                            <p class="font-medium">{{ formData.researchers.filter(m => m.trim()).length }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Start Date</p>
                            <p class="font-medium">{{ formData.start_date || 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Status</p>
                            <p class="font-medium text-green-600">Ongoing (Default)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="mt-8 flex justify-between border-t pt-6">
                <button @click="step = Math.max(1, step-1)" :disabled="step===1" class="px-6 py-3 text-gray-600 disabled:opacity-50">
                    Back
                </button>

                <button v-if="step<4" @click="step++" :disabled="!isStepValid()" class="flex gap-2 items-center bg-[#0C4B05] text-white px-6 py-3 rounded-xl disabled:opacity-50">
                    Next <ArrowRight class="h-4 w-4" />
                </button>

                <button v-else @click="handleSubmit" :disabled="!isStepValid() || isLoading" class="flex gap-2 items-center bg-[#FFCD00] text-[#0C4B05] px-8 py-3 rounded-xl font-semibold disabled:opacity-50">
                    <Target class="h-5 w-5" /> Create Project & Access Dashboard
                </button>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div v-if="isLoading" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-3xl p-12 text-center shadow-2xl">
            <div class="mb-6">
                <div class="h-24 w-24 mx-auto animate-pulse rounded-2xl bg-[#FFCD00]/80 flex items-center justify-center">
                    <FileText class="h-12 w-12 text-[#0C4B05]" />
                </div>
            </div>
            <h3 class="text-xl text-[#0C4B05] mb-2 font-semibold">Creating Your Project...</h3>
            <p class="text-gray-600 text-sm">Please wait while we set up your workspace</p>
        </div>
    </div>
</div>
</template>
