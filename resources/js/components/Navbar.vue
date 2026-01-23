<script setup lang="ts">
import { ref } from 'vue'
import { ChevronDown, Menu, X } from 'lucide-vue-next'
import { Link } from '@inertiajs/vue3'

const isMobileMenuOpen = ref(false)
const isResourcesOpen = ref(false)

const toggleMobileMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}
</script>

<template>
  <header class="bg-white border-b border-gray-100 px-6 py-4 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto flex items-center justify-between">

      <!-- Logo -->
      <div class="flex items-center gap-3 group cursor-pointer">
        <div
          class="w-12 h-12 bg-[#0C4B05] rounded-2xl flex items-center justify-center shadow-lg
                 group-hover:shadow-xl transition-all duration-300 group-hover:scale-105 relative overflow-hidden"
        >
          <div
            class="absolute inset-0 bg-[#FFCD00] translate-y-full
                   group-hover:translate-y-0 transition-transform duration-300"
          ></div>
          <div
            class="text-white relative z-10 group-hover:text-[#0C4B05]
                   transition-colors duration-300"
          >
            CS
          </div>
        </div>

        <div>
          <div class="flex items-center gap-1">
            <span class="text-[#0C4B05]">Connect-</span>
            <span class="text-[#FFCD00]">Shelf</span>
          </div>
          <div class="text-xs text-gray-600">
            Repository & Collaboration
          </div>
        </div>
      </div>

      <!-- Desktop Navigation -->
      <nav class="hidden lg:flex items-center gap-8">
        <Link
          href="/"
          class="text-gray-700 hover:text-[#0C4B05] transition-colors relative group py-2"
        >
          Home
          <span
            class="absolute -bottom-1 left-0 w-0 h-1 bg-[#FFCD00]
                   group-hover:w-full transition-all duration-300"
          ></span>
        </Link>

        <!-- Resources Dropdown (Desktop Hover) -->
       <!-- Desktop Resources Dropdown -->
<div class="relative group">
  <button
    class="flex items-center gap-1 text-gray-700 transition-colors py-2 px-3 rounded-lg
           hover:text-[#0C4B05] group-hover:bg-[#FFCD00]"
  >
    Resources Available
    <ChevronDown
      class="w-4 h-4 transition-transform"
      :class="{ 'rotate-180': isResourcesOpen }"
    />
  </button>

  <!-- Dropdown -->
  <div
    class="absolute top-full mt-2 w-56 bg-white border border-gray-100
           rounded-xl shadow-lg overflow-hidden z-50 opacity-0 group-hover:opacity-100
           invisible group-hover:visible transition-all duration-300"
  >
    <Link
      href="/resources/thesis"
      class="block px-4 py-3 hover:bg-[#FFCD00] hover:text-[#0C4B05] transition-colors"
    >
      Thesis Projects
    </Link>
    <Link
      href="/resources/capstone"
      class="block px-4 py-3 hover:bg-[#FFCD00] hover:text-[#0C4B05] transition-colors"
    >
      Capstone Projects
    </Link>
    <Link
      href="/resources/forms"
      class="block px-4 py-3 hover:bg-[#FFCD00] hover:text-[#0C4B05] transition-colors"
    >
      Forms & Templates
    </Link>
  </div>
</div>


        <Link
          href="#"
          class="text-gray-700 hover:text-[#0C4B05] transition-colors relative group py-2"
        >
          FAQ's
          <span
            class="absolute -bottom-1 left-0 w-0 h-1 bg-[#FFCD00]
                   group-hover:w-full transition-all duration-300"
          ></span>
        </Link>
      </nav>

      <!-- Desktop Auth -->
      <div class="hidden lg:flex items-center gap-3">
        <Link
          v-if="$page.props.auth.user"
          :href="route('dashboard')"
          class="px-6 py-2.5 rounded-sm border border-[#19140035]
                 text-sm text-[#1b1b18] hover:border-[#1915014a]"
        >
          Dashboard
        </Link>

        <template v-else>
          <Link
            :href="route('login')"
            class="px-6 py-2.5 text-[#0C4B05] hover:text-[#FFCD00]
                   transition-colors relative group"
          >
            Log in
            <span
              class="absolute inset-x-0 bottom-0 h-0.5 bg-[#FFCD00]
                     scale-x-0 group-hover:scale-x-100 transition-transform"
            ></span>
          </Link>

          <Link
            :href="route('register')"
            class="px-6 py-2.5 bg-[#0C4B05] text-white rounded-xl
                   hover:bg-[#0C4B05]/90 transition-all duration-300
                   shadow-lg hover:shadow-xl hover:scale-105"
          >
            Register
          </Link>
        </template>
      </div>

      <!-- Mobile Menu Button -->
      <button
        class="lg:hidden text-gray-700 hover:text-[#0C4B05]"
        @click="toggleMobileMenu"
      >
        <X v-if="isMobileMenuOpen" class="w-6 h-6" />
        <Menu v-else class="w-6 h-6" />
      </button>
    </div>

    <!-- Mobile Menu -->
    <div
      v-if="isMobileMenuOpen"
      class="lg:hidden absolute top-full left-0 right-0 bg-white
             border-b border-gray-100 shadow-xl"
    >
      <nav class="flex flex-col gap-1 p-4">
        <Link class="px-4 py-3 rounded-xl hover:bg-[#FFCD00]" href="/">Home</Link>

        <!-- Mobile Resources -->
        <button
          @click="isResourcesOpen = !isResourcesOpen"
          class="px-4 py-3 flex items-center justify-between
                 rounded-xl hover:bg-[#FFCD00]"
        >
          Resources Available
          <ChevronDown
            class="w-4 h-4 transition-transform"
            :class="{ 'rotate-180': isResourcesOpen }"
          />
        </button>

        <div v-if="isResourcesOpen" class="ml-4 flex flex-col gap-1">
          <Link href="/resources/thesis" class="px-4 py-2 rounded-lg hover:bg-[#FFCD00] hover:text-[#0C4B05]">
            Thesis Projects
          </Link>
          <Link href="/resources/capstone" class="px-4 py-2 rounded-lg hover:bg-[#FFCD00] hover:text-[#0C4B05]">
            Capstone Projects
          </Link>
          <Link href="/resources/forms" class="px-4 py-2 rounded-lg hover:bg-[#FFCD00] hover:text-[#0C4B05]">
            Forms & Templates
          </Link>
        </div>

        <Link class="px-4 py-3 rounded-xl hover:bg-[#FFCD00]/90" href="#">
          FAQ's
        </Link>
      </nav>
    </div>
  </header>
</template>
