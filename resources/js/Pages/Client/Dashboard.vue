<script setup>
import { Head } from '@inertiajs/vue3';
import ClientLayout from '@/Layouts/ClientLayout.vue';

defineProps({
    projects: Array,
});
</script>

<template>
    <Head title="مشاريعي" />

    <ClientLayout>
        <div class="mb-8 flex justify-between items-center">
            <div>
                 <h1 class="text-3xl font-bold text-dark font-heading">مشاريعي</h1>
                 <p class="text-gray-500 mt-2">تابع حالة مشاريعك وتواصل مع فريق العمل</p>
            </div>
            <button class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg hover:bg-orange-600 transition-colors">
                طلب مشروع جديد
            </button>
        </div>

        <div v-if="projects.length > 0" class="grid gap-6">
            <!-- Project Card (Loop here) -->
            <div v-for="project in projects" :key="project.id" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
                {{ project.name }}
            </div>
        </div>

        <div v-else class="text-center py-20 bg-white rounded-3xl border border-gray-200 border-dashed">
            <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                <svg class="w-10 h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
            <h3 class="text-xl font-bold text-dark mb-2">لا توجد مشاريع حالياً</h3>
            <p class="text-gray-500 max-w-md mx-auto mb-8">لم تقم ببدء أي مشروع معنا بعد. ابدأ الآن واطلب خدمتك الأولى لترى أفكارك تتحول لواقع.</p>
        </div>
    </ClientLayout>
</template>
