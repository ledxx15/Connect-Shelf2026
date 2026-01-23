<script setup lang="ts">
import NavMain from '@/components/AdminNavMain.vue';
import NavUser from '@/components/AdminNavUser.vue';
import NavProjects from '@/components/NavProjects.vue';
import TeamSwitcher from '@/components/TeamSwitcher.vue';
import { AudioWaveform, Command, GalleryVerticalEnd } from 'lucide-vue-next';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarRail } from '@/components/ui/sidebar';

// Admin sidebar data
const adminData = {
  user: {
    name: 'shadcn',
    email: 'm@example.com',
    avatar: '/avatars/shadcn.jpg',
  },
  teams: [
    { name: 'Acme Inc', logo: GalleryVerticalEnd, plan: 'Enterprise' },
    { name: 'Acme Corp.', logo: AudioWaveform, plan: 'Startup' },
    { name: 'Evil Corp.', logo: Command, plan: 'Free' },
  ],
  navMain: [
    { title: 'Overview', href: route('admin.dashboard'), isActive: true, icon: GalleryVerticalEnd },
    { title: 'Users', href: route('admin.users'), icon: AudioWaveform },
    { title: 'Projects', href: route('admin.projects'), icon: Command },
  ],
  projects: [
    { name: 'Project Alpha', href: '/admin/projects/alpha' },
    { name: 'Project Beta', href: '/admin/projects/beta' },
  ],
};
</script>

<template>
  <Sidebar collapsible="icon" variant="inset">
    <!-- Header: Team Switcher -->
    <SidebarHeader>
      <TeamSwitcher :teams="adminData.teams" />
    </SidebarHeader>

    <!-- Content: Main Navigation + Projects -->
    <SidebarContent>
      <NavMain :items="adminData.navMain" />
      <NavProjects :projects="adminData.projects" />
    </SidebarContent>

    <!-- Footer: User Info -->
    <SidebarFooter>
      <NavUser :user="adminData.user" />
    </SidebarFooter>

    <!-- Sidebar Rail -->
    <SidebarRail />
  </Sidebar>
</template>
