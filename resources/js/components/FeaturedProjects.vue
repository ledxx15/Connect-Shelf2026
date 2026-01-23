<script setup lang="ts">
import { ref } from 'vue';
import { ArrowRight, FileText, User, Calendar, Eye, Download, X } from 'lucide-vue-next';

interface Project {
  id: number;
  type: 'thesis' | 'capstone';
  title: string;
  author: string;
  department: string;
  year: string;
  views: string;
  downloads: string;
  abstract: string;
}

const projects: Project[] = [
  {
    id: 1,
    type: 'thesis',
    title: 'Machine Learning Applications in Agricultural Optimization',
    author: 'John Doe',
    department: 'Computer Science',
    year: '2025',
    views: '1.2k',
    downloads: '342',
    abstract: 'An innovative approach to applying machine learning algorithms in optimizing agricultural processes and crop yield predictions.'
  },
  {
    id: 2,
    type: 'capstone',
    title: 'Blockchain-Based Supply Chain Management System',
    author: 'Sarah Labhait',
    department: 'Information Technology',
    year: '2025',
    views: '980',
    downloads: '256',
    abstract: 'A comprehensive system leveraging blockchain technology to enhance transparency and efficiency in supply chain operations.'
  },
  {
    id: 3,
    type: 'thesis',
    title: 'Sustainable Urban Development: A Data-Driven Approach',
    author: 'Emily Chen',
    department: 'Environmental Studies',
    year: '2025',
    views: '1.5k',
    downloads: '421',
    abstract: 'Exploring data analytics and modeling techniques to inform sustainable urban planning and development strategies.'
  }
];

const selectedProject = ref<Project | null>(null);

const viewDetails = (project: Project) => {
  selectedProject.value = project;
};

const closeModal = () => {
  selectedProject.value = null;
};
</script>

<template>
  <section class="py-16 px-6 pb-24">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
        <div>
          <h2 class="text-5xl text-[#0C4B05] mb-3">
            Featured <span class="text-[#FFCD00]">Projects</span>
          </h2>
          <p class="text-lg text-gray-600">
            Discover the latest research and academic work
          </p>
        </div>
        <button class="flex items-center gap-2 px-6 py-3 bg-white border-2 border-gray-200 text-[#0C4B05] hover:border-[#FFCD00] hover:bg-[#FFCD00]/5 rounded-xl transition-all duration-300 group mt-4 md:mt-0 shadow-sm hover:shadow-md">
          View All
          <ArrowRight class="w-4 h-4 group-hover:translate-x-1 transition-transform" />
        </button>
      </div>

      <!-- Project List -->
      <div class="space-y-6">
        <div 
          v-for="project in projects" 
          :key="project.id" 
          class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border-2 border-gray-100 hover:border-[#FFCD00] group"
        >
          <!-- Header Row -->
          <div class="flex items-start justify-between mb-4">
            <div class="flex-1">
              <div class="flex items-center gap-3 mb-3">
                <!-- Type Badge -->
                <span :class="['inline-flex items-center gap-1.5 px-4 py-1.5 text-xs rounded-xl transition-all duration-300', project.type === 'thesis' ? 'bg-[#FFCD00] text-[#0C4B05]' : 'bg-[#0C4B05] text-white']">
                  <FileText class="w-3.5 h-3.5" />
                  {{ project.type === 'thesis' ? 'Thesis' : 'Capstone' }}
                </span>
                <!-- Year Badge -->
                <span class="px-3 py-1.5 bg-gray-100 text-gray-700 text-xs rounded-lg">
                  {{ project.year }}
                </span>
              </div>
              
              <!-- Title -->
              <h3 class="text-2xl text-gray-900 mb-3 group-hover:text-[#0C4B05] transition-colors">
                {{ project.title }}
              </h3>
              
              <!-- Abstract -->
              <p class="text-gray-600 mb-4 line-clamp-2">
                {{ project.abstract }}
              </p>
              
              <!-- Metadata -->
              <div class="flex items-center gap-6 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                  <User class="w-4 h-4 text-[#0C4B05]" />
                  <span>{{ project.author }}</span>
                </div>
                <div class="flex items-center gap-2">
                  <Calendar class="w-4 h-4 text-[#0C4B05]" />
                  <span>{{ project.department }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Footer Row -->
          <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <!-- Stats -->
            <div class="flex items-center gap-6 text-sm text-gray-600">
              <div class="flex items-center gap-1.5">
                <Eye class="w-4 h-4 text-gray-400" />
                <span>{{ project.views }} views</span>
              </div>
              <div class="flex items-center gap-1.5">
                <Download class="w-4 h-4 text-gray-400" />
                <span>{{ project.downloads }} downloads</span>
              </div>
            </div>

            <!-- View Details Button -->
            <button 
              @click="viewDetails(project)"
              class="px-6 py-2.5 bg-[#0C4B05] text-white rounded-xl hover:bg-[#0C4B05]/90 transition-all duration-300 shadow-md hover:shadow-lg relative overflow-hidden group/btn"
            >
              <span class="absolute inset-0 bg-[#FFCD00] translate-y-full group-hover/btn:translate-y-0 transition-transform duration-300"></span>
              <span class="relative z-10 group-hover/btn:text-[#0C4B05] transition-colors duration-300">View Details</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Project Details Modal -->
    <div v-if="selectedProject" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fadeIn">
      <div class="bg-white rounded-3xl max-w-3xl w-full shadow-2xl max-h-[90vh] overflow-y-auto animate-slideIn">
        <!-- Modal Header -->
        <div :class="selectedProject.type === 'thesis' ? 'bg-gradient-to-r from-[#FFCD00] to-[#FFCD00]/80' : 'bg-gradient-to-r from-[#0C4B05] to-[#0C4B05]/80' " class="p-6 rounded-t-3xl sticky top-0 z-10">
          <div class="flex items-start justify-between">
            <div class="flex-1 pr-4">
              <div class="flex items-center gap-3 mb-3">
                <span :class="['inline-flex items-center gap-1.5 px-4 py-1.5 text-xs rounded-xl', selectedProject.type === 'thesis' ? 'bg-[#0C4B05] text-white' : 'bg-[#FFCD00] text-[#0C4B05]']">
                  <FileText class="w-3.5 h-3.5" />
                  {{ selectedProject.type === 'thesis' ? 'Thesis' : 'Capstone' }}
                </span>
                <span :class="['px-3 py-1.5 text-xs rounded-lg', selectedProject.type === 'thesis' ? 'bg-[#0C4B05]/20 text-[#0C4B05]' : 'bg-white/20 text-white']">
                  {{ selectedProject.year }}
                </span>
              </div>
              <h2 :class="selectedProject.type === 'thesis' ? 'text-2xl text-[#0C4B05]' : 'text-2xl text-white'">
                {{ selectedProject.title }}
              </h2>
            </div>
            <button @click="closeModal" :class="['w-10 h-10 rounded-xl transition-all duration-300 flex items-center justify-center flex-shrink-0', selectedProject.type === 'thesis' ? 'bg-[#0C4B05]/20 hover:bg-[#0C4B05]/30 text-[#0C4B05]' : 'bg-white/20 hover:bg-white/30 text-white']">
              <X class="w-6 h-6" />
            </button>
          </div>
        </div>

        <!-- Modal Content -->
        <div class="p-6 space-y-6">
          <!-- Author & Department -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-gray-50 rounded-xl p-4">
              <div class="flex items-center gap-2 text-gray-600 mb-1">
                <User class="w-4 h-4 text-[#0C4B05]" />
                <span class="text-sm">Author</span>
              </div>
              <p class="text-gray-900">{{ selectedProject.author }}</p>
            </div>
            <div class="bg-gray-50 rounded-xl p-4">
              <div class="flex items-center gap-2 text-gray-600 mb-1">
                <Calendar class="w-4 h-4 text-[#0C4B05]" />
                <span class="text-sm">Department</span>
              </div>
              <p class="text-gray-900">{{ selectedProject.department }}</p>
            </div>
          </div>

          <!-- Statistics -->
          <div class="grid grid-cols-2 gap-4">
            <div class="bg-blue-50 rounded-xl p-4 border-2 border-blue-100">
              <div class="flex items-center gap-2 text-blue-600 mb-1">
                <Eye class="w-5 h-5" />
                <span class="text-sm">Views</span>
              </div>
              <p class="text-2xl text-blue-700">{{ selectedProject.views }}</p>
            </div>
            <div class="bg-green-50 rounded-xl p-4 border-2 border-green-100">
              <div class="flex items-center gap-2 text-green-600 mb-1">
                <Download class="w-5 h-5" />
                <span class="text-sm">Downloads</span>
              </div>
              <p class="text-2xl text-green-700">{{ selectedProject.downloads }}</p>
            </div>
          </div>

          <!-- Abstract -->
          <div>
            <h3 class="text-[#0C4B05] mb-3">Abstract</h3>
            <p class="text-gray-700 leading-relaxed">{{ selectedProject.abstract }}</p>
          </div>

          <!-- Additional Info -->
          <div class="bg-gradient-to-r from-[#FFCD00]/10 to-[#0C4B05]/10 rounded-xl p-4 border-2 border-[#FFCD00]/30">
            <p class="text-sm text-gray-600">
              This project was completed in {{ selectedProject.year }} as part of the {{ selectedProject.department }} program.
              For more information or to access the full document, please contact the repository administrator.
            </p>
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-3 pt-4">
            <button class="flex-1 px-6 py-3 bg-gradient-to-r from-[#0C4B05] to-[#0C4B05]/80 text-white rounded-xl hover:shadow-lg transition-all duration-300 hover:scale-105 flex items-center justify-center gap-2">
              <Download class="w-5 h-5" />
              <span>Download PDF</span>
            </button>
            <button @click="closeModal" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-all duration-300">
              Close
            </button>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
