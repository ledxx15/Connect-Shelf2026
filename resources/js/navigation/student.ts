import { LayoutGrid, Folder, BookOpen } from 'lucide-vue-next'

export default [
    { title: 'Overview', href: route('student.dashboard'), icon: LayoutGrid },
    { title: 'My Submission', href: route('student.documents'), icon: Folder },
    { title: 'Tasks', href: route('student.tasks'), icon: BookOpen },
]
