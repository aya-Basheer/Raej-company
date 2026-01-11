<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    projects: Object,
});
</script>

<template>
    <Head title="إدارة المشاريع" />

    <AdminLayout>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-dark">المشاريع</h2>
            <Link 
                href="/admin/projects/create" 
                class="bg-primary text-white px-4 py-2 rounded-xl text-sm font-bold hover:bg-orange-600 transition-colors"
            >
                إضافة مشروع جديد
            </Link>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right">
                    <thead class="bg-gray-50 text-gray-500 text-sm">
                        <tr>
                            <th class="px-6 py-4 font-medium">اسم المشروع</th>
                            <th class="px-6 py-4 font-medium">العميل</th>
                            <th class="px-6 py-4 font-medium">الخدمة</th>
                            <th class="px-6 py-4 font-medium">الحالة</th>
                            <th class="px-6 py-4 font-medium">تاريخ البدء</th>
                            <th class="px-6 py-4 font-medium">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr v-for="project in projects.data" :key="project.id" class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 font-medium text-dark">{{ project.name }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ project.user ? project.user.name : '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ project.service ? project.service.name : '-' }}</td>
                            <td class="px-6 py-4">
                                <span 
                                    class="px-2 py-1 rounded-full text-xs font-bold"
                                    :class="{
                                        'bg-yellow-100 text-yellow-700': project.status === 'pending',
                                        'bg-blue-100 text-blue-700': project.status === 'processing',
                                        'bg-green-100 text-green-700': project.status === 'completed',
                                        'bg-red-100 text-red-700': project.status === 'cancelled',
                                    }"
                                >
                                    {{ project.status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-400 text-sm">{{ project.start_date }}</td>
                            <td class="px-6 py-4 flex gap-2">
                                <Link :href="`/admin/projects/${project.id}/edit`" class="text-blue-500 hover:text-blue-700">تعديل</Link>
                                <button class="text-red-500 hover:text-red-700">حذف</button>
                            </td>
                        </tr>
                        <tr v-if="projects.data.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                لا توجد مشاريع حالياً.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <!-- Pagination could be added here -->
        </div>
    </AdminLayout>
</template>
