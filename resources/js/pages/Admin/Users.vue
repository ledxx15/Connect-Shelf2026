<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import axios from 'axios';
import AppSidebar from '@/components/AdminAppSider.vue';
import { Breadcrumb, BreadcrumbItem, BreadcrumbList, BreadcrumbSeparator } from '@/components/ui/breadcrumb';
import { Separator } from '@/components/ui/separator';
import { SidebarInset, SidebarProvider, SidebarTrigger } from '@/components/ui/sidebar';

// Types
interface User {
  id: number;
  name: string;
  email: string;
  user_type: string;
  department: string;
}

// Reactive state
const users = ref<User[]>([]);
const searchQuery = ref<string>('');
const userTypeFilter = ref<string>('All');
const departmentFilter = ref<string>('All');
const loading = ref(false);
const error = ref<string>('');

// Get unique user types and departments from data
const userTypes = computed(() => {
  const types = new Set(users.value.map(u => u.user_type));
  return ['All', ...Array.from(types)];
});

const departments = computed(() => {
  const depts = new Set(users.value.map(u => u.department));
  return ['All', ...Array.from(depts)];
});

// Filtered users based on all filters
const filteredUsers = computed(() => {
  return users.value.filter(user => {
    const matchesSearch = searchQuery.value === '' || 
      user.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      user.email.toLowerCase().includes(searchQuery.value.toLowerCase());
    
    const matchesType = userTypeFilter.value === 'All' || 
      user.user_type === userTypeFilter.value;
    
    const matchesDept = departmentFilter.value === 'All' || 
      user.department === departmentFilter.value;
    
    return matchesSearch && matchesType && matchesDept;
  });
});

// Statistics
const totalUsers = computed(() => users.value.length);
const filteredCount = computed(() => filteredUsers.value.length);

// Fetch users - mock data for demonstration
async function fetchUsers() {
  loading.value = true;
  error.value = '';
  try {
    // Simulate API delay
    await new Promise(resolve => setTimeout(resolve, 500));
    
    // Mock user data
    users.value = [
      { id: 1, name: 'John Doe', email: 'john.doe@university.edu', user_type: 'Faculty', department: 'CS' },
      { id: 2, name: 'Jane Smith', email: 'jane.smith@university.edu', user_type: 'Faculty', department: 'IT' },
      { id: 3, name: 'Robert Johnson', email: 'robert.j@university.edu', user_type: 'IT', department: 'CS' },
      { id: 4, name: 'Emily Davis', email: 'emily.davis@university.edu', user_type: 'Faculty', department: 'Engineering' },
      { id: 5, name: 'Michael Brown', email: 'michael.b@university.edu', user_type: 'IT', department: 'IT' },
      { id: 6, name: 'Sarah Wilson', email: 'sarah.wilson@university.edu', user_type: 'Admin', department: 'CS' },
      { id: 7, name: 'David Martinez', email: 'david.m@university.edu', user_type: 'Faculty', department: 'Mathematics' },
      { id: 8, name: 'Lisa Anderson', email: 'lisa.anderson@university.edu', user_type: 'Student', department: 'CS' },
      { id: 9, name: 'James Taylor', email: 'james.taylor@university.edu', user_type: 'IT', department: 'Engineering' },
      { id: 10, name: 'Maria Garcia', email: 'maria.garcia@university.edu', user_type: 'Faculty', department: 'IT' },
      { id: 11, name: 'Christopher Lee', email: 'chris.lee@university.edu', user_type: 'Student', department: 'Mathematics' },
      { id: 12, name: 'Patricia White', email: 'patricia.w@university.edu', user_type: 'Admin', department: 'IT' },
    ];
  } catch (err: any) {
    console.error('Error fetching users:', err);
    error.value = 'Failed to fetch users';
  } finally {
    loading.value = false;
  }
}

// Reset filters
function resetFilters() {
  searchQuery.value = '';
  userTypeFilter.value = 'All';
  departmentFilter.value = 'All';
}

// Fetch users on mount
onMounted(() => fetchUsers());
</script>

<template>
  <SidebarProvider>
    <AppSidebar />
    <SidebarInset>
      <!-- Header -->
      <header class="group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 flex h-16 shrink-0 items-center gap-2 transition-[width,height] ease-linear">
        <div class="flex items-center gap-2 px-4">
          <SidebarTrigger class="-ml-1" />
          <Separator orientation="vertical" class="mr-2 data-[orientation=vertical]:h-4" />
          <Breadcrumb>
            <BreadcrumbList>
              <BreadcrumbItem class="hidden md:block">Dashboard</BreadcrumbItem>
              <BreadcrumbSeparator class="hidden md:block" />
              <BreadcrumbItem>Users</BreadcrumbItem>
            </BreadcrumbList>
          </Breadcrumb>
        </div>
      </header>

      <!-- Filters Section -->
      <div class="border-b bg-white p-4">
        <div class="mb-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
          <h1 class="text-2xl font-bold text-gray-900">User Management</h1>
          <button
            @click="resetFilters"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50"
          >
            Reset Filters
          </button>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
          <!-- Search Input -->
          <div class="relative">
            <input
              v-model="searchQuery"
              type="text"
              placeholder="Search by name or email..."
              class="w-full rounded-lg border border-gray-300 px-4 py-2 pl-10 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
            />
            <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>

          <!-- User Type Filter -->
          <select
            v-model="userTypeFilter"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
          >
            <option v-for="type in userTypes" :key="type" :value="type">
              {{ type === 'All' ? 'All Types' : type }}
            </option>
          </select>

          <!-- Department Filter -->
          <select
            v-model="departmentFilter"
            class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
          >
            <option v-for="dept in departments" :key="dept" :value="dept">
              {{ dept === 'All' ? 'All Departments' : dept }}
            </option>
          </select>
        </div>

        <!-- Active Filters Display -->
        <div v-if="searchQuery || userTypeFilter !== 'All' || departmentFilter !== 'All'" class="mt-4 flex flex-wrap gap-2">
          <span class="text-sm text-gray-600">Active filters:</span>
          <span v-if="searchQuery" class="rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800">
            Search: "{{ searchQuery }}"
          </span>
          <span v-if="userTypeFilter !== 'All'" class="rounded-full bg-purple-100 px-3 py-1 text-xs font-medium text-purple-800">
            Type: {{ userTypeFilter }}
          </span>
          <span v-if="departmentFilter !== 'All'" class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-800">
            Department: {{ departmentFilter }}
          </span>
        </div>
      </div>

      <!-- Main Content -->
      <div class="flex flex-1 flex-col gap-4 p-4">
        <!-- Loading State -->
        <div v-if="loading" class="flex items-center justify-center py-12">
          <div class="h-12 w-12 animate-spin rounded-full border-4 border-blue-500 border-t-transparent"></div>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="rounded-lg border border-red-200 bg-red-50 p-4 text-red-800">
          <p class="font-medium">Error loading users</p>
          <p class="text-sm">{{ error }}</p>
          <button @click="fetchUsers" class="mt-2 text-sm font-medium underline hover:no-underline">
            Retry
          </button>
        </div>

        <!-- Content -->
        <template v-else>
          <!-- Statistics Summary -->
          <div class="mb-2 flex items-center gap-4 text-sm text-gray-600">
            <span>Total Users: <strong class="text-gray-900">{{ totalUsers }}</strong></span>
            <span>•</span>
            <span>Showing: <strong class="text-gray-900">{{ filteredCount }}</strong></span>
          </div>

          <!-- No Results -->
          <div v-if="filteredUsers.length === 0" class="rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
            </svg>
            <h3 class="mt-2 text-lg font-medium text-gray-900">No users found</h3>
            <p class="mt-1 text-sm text-gray-500">Try adjusting your filters or search query</p>
            <button
              @click="resetFilters"
              class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
              Clear All Filters
            </button>
          </div>

          <!-- User Cards Grid -->
          <div v-else class="grid auto-rows-min gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <div
              v-for="user in filteredUsers"
              :key="user.id"
              class="group cursor-pointer rounded-2xl border border-gray-200 bg-white p-6 shadow transition-all duration-300 hover:shadow-lg hover:border-blue-300"
            >
              <div class="mb-4 flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition-colors group-hover:bg-indigo-100">
                  <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                  </svg>
                </div>
                <span class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                  Active
                </span>
              </div>
              
              <h2 class="text-xl font-bold text-gray-900 truncate" :title="user.name">
                {{ user.name }}
              </h2>
              <p class="mt-1 text-sm text-gray-600 truncate" :title="user.email">
                {{ user.email }}
              </p>
              
              <div class="mt-4 flex gap-2">
                <span class="rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-700">
                  {{ user.user_type }}
                </span>
                <span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700">
                  {{ user.department }}
                </span>
              </div>
            </div>
          </div>
        </template>
      </div>
    </SidebarInset>
  </SidebarProvider>
</template>