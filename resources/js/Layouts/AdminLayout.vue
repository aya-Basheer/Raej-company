<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';

const showingNavigationDropdown = ref(false);
const page = usePage();
</script>

<template>
    <div class="min-h-screen bg-gray-100 font-sans" dir="rtl">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 right-0 z-50 w-64 bg-white border-l border-gray-200 transform transition-transform duration-300 md:translate-x-0" :class="showingNavigationDropdown ? 'translate-x-0' : 'translate-x-full'">
            <div class="flex items-center justify-center p-6 border-b border-gray-100">
                <Link href="/admin/dashboard" class="flex items-center gap-2">
                    <ApplicationLogo class="h-8 w-auto fill-current text-primary" />
                    <span class="text-xl font-bold font-heading text-dark">لوحة التحكم</span>
                </Link>
            </div>

            <div class="py-6 px-4 space-y-2">
                <Link href="/admin/dashboard" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors" :class="$page.url.startsWith('/admin/dashboard') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50'">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    <span>الرئيسية</span>
                </Link>

                <Link href="/admin/projects" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors" :class="$page.url.startsWith('/admin/projects') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50'">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" /></svg>
                    <span>المشاريع</span>
                </Link>

                <Link href="/messages" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors" :class="$page.url.startsWith('/messages') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50'">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                    <span>الرسائل</span>
                </Link>

                <Link href="/admin/clients" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-colors" :class="$page.url.startsWith('/admin/clients') ? 'bg-primary/10 text-primary font-bold' : 'text-gray-600 hover:bg-gray-50'">
                     <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span>العملاء</span>
                </Link>
            </div>
            
             <div class="absolute bottom-0 w-full p-4 border-t border-gray-100">
                <Link :href="route('logout')" method="post" as="button" class="flex w-full items-center gap-3 px-4 py-3 rounded-xl text-red-500 hover:bg-red-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    <span>تسجيل الخروج</span>
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="md:mr-64 transition-all duration-300">
            <!-- Header -->
            <header class="bg-white border-b border-gray-200 sticky top-0 z-40">
                <div class="px-6 py-4 flex justify-between items-center">
                    <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="md:hidden text-gray-500 hover:text-dark">
                         <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    </button>

                    <h2 class="font-bold text-xl text-dark">لوحة التحكم</h2>

                    <div class="flex items-center gap-4">
                         <Link 
                            :href="$page.props.locale === 'ar' ? route('lang.switch', 'en') : route('lang.switch', 'ar')"
                            class="text-gray-500 hover:text-primary transition-colors p-2 rounded-full hover:bg-gray-100"
                            :title="$page.props.locale === 'ar' ? 'English' : 'العربية'"
                        >
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </Link>

                         <div class="text-left hidden sm:block">
                            <div class="font-bold text-sm text-dark">{{ $page.props.auth.user.name }}</div>
                            <div class="text-xs text-gray-500">مسؤول النظام</div>
                        </div>
                         <div class="w-10 h-10 rounded-full bg-gray-200 overflow-hidden">
                             <img :src="`https://ui-avatars.com/api/?name=${$page.props.auth.user.name}&background=random`" alt="Admin" />
                         </div>
                    </div>
                </div>
            </header>

            <main class="p-6">
                 <slot />
            </main>
        </div>
    </div>
</template>
