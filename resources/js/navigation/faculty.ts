import { LayoutGrid, Users, ListChecks } from 'lucide-vue-next'

export default [
    { title: 'Overview', href: route('faculty.dashboard'), icon: LayoutGrid },
    { title: 'Students', href: route('faculty.students'), icon: Users },
    { title: 'Tasks', href: route('faculty.tasks'), icon: ListChecks },
    
]
