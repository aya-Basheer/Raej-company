<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    conversations: Array,
});
</script>

<template>
    <Head title="الرسائل" />

    <AdminLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                الرسائل الواردة
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900 border-b border-gray-200">
                        <div v-if="conversations.length > 0" class="space-y-4">
                            <Link 
                                v-for="user in conversations" 
                                :key="user.id" 
                                :href="route('messages.show', user.id)"
                                class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors"
                            >
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-lg">
                                        {{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-lg">{{ user.name }}</h3>
                                        <p class="text-sm text-gray-500">{{ user.email }}</p>
                                    </div>
                                </div>
                                <div v-if="user.unread_count > 0" class="bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">
                                    {{ user.unread_count }} رسائل جديدة
                                </div>
                                <div v-else class="text-gray-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                </div>
                            </Link>
                        </div>
                        <div v-else class="text-center py-10 text-gray-500">
                            لا توجد محادثات نشطة حالياً.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
