<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Eye, EyeOff, LoaderCircle, Lock, Mail } from 'lucide-vue-next';
import { computed, ref, watch } from 'vue';

const props = defineProps<{
    colleges: Array<any>;
    departments: Array<any>;
}>();

const step = ref(1);

const form = useForm({
    first_name: '',
    middle_name: '',
    last_name: '',
    extension_name: '',
    college_id: null as number | null,
    department_id: null as number | null,
    user_type: null as number | null,
    expertise: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const filteredDepartments = computed(() => {
    if (!form.college_id) return [];
    return props.departments.filter((d) => d.college_id === form.college_id);
});

watch(
    () => form.college_id,
    () => {
        form.department_id = null;
    },
);

const nextStep = () => {
    if (step.value < 3) step.value++;
};

const prevStep = () => {
    if (step.value > 1) step.value--;
};

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};

const showPassword = ref(false);
const showConfirmPassword = ref(false);
</script>

<template>
    <Head title="Register" />
    <div class="flex min-h-screen items-center justify-center bg-white px-6">
        <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-2xl">
            <div class="mb-6 text-center">
                <img src="/images/logo.jpg" alt="Connect-Shelf" class="mx-auto mb-3 h-20 w-20 object-contain" />
                <h1 class="text-3xl font-bold text-[#0C4B05]">Create an Account</h1>
            </div>
            <div class="mb-6 flex justify-center gap-3">
                <div v-for="n in 3" :key="n" class="h-2 w-10 rounded-full transition-all" :class="step >= n ? 'bg-[#0C4B05]' : 'bg-gray-200'" />
            </div>
            <form @submit.prevent="submit" class="space-y-5">
                <div v-if="step === 1" class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">First Name</label>
                        <input
                            v-model="form.first_name"
                            type="text"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Middle Name</label>
                        <input
                            v-model="form.middle_name"
                            type="text"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Last Name</label>
                        <input
                            v-model="form.last_name"
                            type="text"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Extension Name</label>
                        <input
                            v-model="form.extension_name"
                            type="text"
                            placeholder="Jr., Sr., III"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        />
                    </div>
                </div>
                <div v-if="step === 2" class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">College</label>
                        <select
                            v-model="form.college_id"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        >
                            <option value="" disabled>Select College</option>
                            <option v-for="college in colleges" :key="college.id" :value="college.id">
                                {{ college.name }}
                            </option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Department</label>
                        <select
                            v-model="form.department_id"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        >
                            <option value="" disabled>Select Department</option>
                            <option v-for="dept in filteredDepartments" :key="dept.id" :value="dept.id">
                                {{ dept.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Affiliation</label>
                        <select
                            v-model="form.user_type"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        >
                            <option value="" disabled>Select Affiliation</option>
                            <option value="1">Faculty</option>
                            <option value="2">Student</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Expertise</label>
                        <textarea
                            v-model="form.expertise"
                            rows="3"
                            class="w-full rounded-xl border border-gray-300 py-3 pl-4 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                        />
                    </div>
                </div>
                <div v-if="step === 3" class="space-y-4">
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Email</label>
                        <div class="relative">
                            <Mail class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                            <input
                                type="email"
                                v-model="form.email"
                                class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-4 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                            />
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Password</label>
                        <div class="relative">
                            <Lock class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                v-model="form.password"
                                class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-12 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                            />
                            <button
                                type="button"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0C4B05]"
                                @click="showPassword = !showPassword"
                            >
                                <EyeOff v-if="showPassword" class="h-5 w-5" />
                                <Eye v-else class="h-5 w-5" />
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm text-gray-700">Confirm Password</label>
                        <div class="relative">
                            <Lock class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
                            <input
                                :type="showConfirmPassword ? 'text' : 'password'"
                                v-model="form.password_confirmation"
                                class="w-full rounded-xl border border-gray-300 py-3 pl-12 pr-12 outline-none transition focus:border-[#FFCD00] focus:ring-2 focus:ring-[#FFCD00]/30"
                            />
                            <button
                                type="button"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0C4B05]"
                                @click="showConfirmPassword = !showConfirmPassword"
                            >
                                <EyeOff v-if="showConfirmPassword" class="h-5 w-5" />
                                <Eye v-else class="h-5 w-5" />
                            </button>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex justify-between gap-3">
                    <button
                        v-if="step > 1"
                        type="button"
                        class="flex-1 rounded-full border border-gray-300 px-6 py-3 text-gray-700 transition hover:scale-105 hover:border-[#0C4B05]"
                        @click="prevStep"
                    >
                        Back
                    </button>
                    <button
                        v-if="step < 3"
                        type="button"
                        class="flex-1 rounded-full bg-[#0C4B05] px-6 py-3 text-white transition hover:scale-105 hover:bg-[#0A3A03]"
                        @click="nextStep"
                    >
                        Next
                    </button>
                    <button
                        v-if="step === 3"
                        type="submit"
                        class="flex flex-1 items-center justify-center gap-2 rounded-full bg-[#FFCD00] px-6 py-3 text-[#0C4B05] transition hover:scale-105 hover:bg-[#e6b800]"
                        :disabled="form.processing"
                    >
                        <LoaderCircle v-if="form.processing" class="h-4 w-4 animate-spin" />
                        Register
                    </button>
                </div>
                <p class="mt-6 text-center text-sm text-gray-600">
                    Already have an account?
                    <a :href="route('login')" class="text-[#0C4B05] transition hover:text-[#FFCD00]"> Login </a>
                </p>
            </form>
        </div>
    </div>
</template>
