<script setup lang="ts">
import { ref } from 'vue'
import { Search, Sparkles } from 'lucide-vue-next'

const searchQuery = ref('')
const activeFilter = ref<string | null>(null)


const handleSearch = () => {
  console.log('Searching for:', searchQuery.value)
}
</script>

<template>
  <section class="py-24  pb-24 px-5 relative overflow-hidden">
    <div class="max-w-4xl mx-auto text-center relative z-10 -mt-8">
     
      <!-- Heading -->
      <h1 class="text-1xl md:text-7xl text-[#0C4B05] mb-10 tracking-tight">
        Explore <span class="text-[#FFCD00]">Projects</span>
      </h1>

      <p class="text-xl text-gray-600 mb-12 max-w-2xl mx-auto">
        Search through thesis and capstone works from talented researchers and students
      </p>

      <!-- Search Bar -->
      <div class="flex flex-col sm:flex-row gap-3 max-w-3xl mx-auto mb-8">
        <div
          class="flex-1 flex items-center gap-4 bg-white rounded-2xl px-6 py-4 shadow-lg hover:shadow-2xl transition-all duration-300 border-2 border-gray-100 focus-within:border-[#FFCD00] focus-within:shadow-xl group"
        >
          <Search
            class="w-5 h-5 text-gray-400 group-focus-within:text-[#0C4B05] transition-colors duration-300"
          />
          <input
            type="text"
            placeholder="Search Thesis, Projects....."
            v-model="searchQuery"
            @keydown.enter="handleSearch"
            class="flex-1 outline-none text-gray-700 placeholder:text-gray-400"
          />
        </div>

        <button
          @click="handleSearch"
          class="px-10 py-4 bg-[#0C4B05] text-white rounded-2xl hover:bg-[#0C4B05]/90 transition-all duration-300 shadow-lg hover:shadow-2xl hover:scale-105 active:scale-95 relative overflow-hidden group"
        >
          <span
            class="absolute inset-0 bg-[#FFCD00] translate-x-full group-hover:translate-x-0 transition-transform duration-300"
          ></span>
          <span
            class="relative z-10 group-hover:text-[#0C4B05] transition-colors duration-300"
          >
            Search
          </span>
        </button>
      </div>

      <!-- Quick Filters -->
      <div class="flex flex-wrap justify-center gap-3">
       
      </div>
    </div>
  </section>
</template>
