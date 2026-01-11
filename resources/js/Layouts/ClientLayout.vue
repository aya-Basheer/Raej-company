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
    <div class="min-h-screen bg-gray-50 font-sans" dir="rtl">
        <!-- Navbar -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="shrink-0 flex items-center">
                            <Link href="/client/dashboard">
                                <ApplicationLogo class="block h-9 w-auto fill-current text-primary" />
                            </Link>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden space-x-8 space-x-reverse sm:-my-px sm:mr-10 sm:flex">
                            <Link href="/client/dashboard" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium leading-5 transition duration-150 ease-in-out" :class="route().current('client.dashboard') ? 'border-primary text-gray-900 focus:border-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'">
                                مشاريعي
                            </Link>
                            <Link href="/profile" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                الملف الشخصي
                            </Link>
                            <Link href="/messages" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out">
                                الدعم الفني
                            </Link>
                        </div>
                    </div>

                    <!-- Settings Dropdown -->
                    <div class="hidden sm:flex sm:items-center sm:ml-6">
                        <div class="relative ml-4">
                             <Link 
                                :href="$page.props.locale === 'ar' ? route('lang.switch', 'en') : route('lang.switch', 'ar')"
                                class="text-gray-500 hover:text-gray-700 transition-colors p-1 block"
                                :title="$page.props.locale === 'ar' ? 'English' : 'العربية'"
                            >
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </Link>
                        </div>
                        
                        <!-- Notifications Dropdown -->
                        <div class="relative ml-4">
                            <Dropdown align="left" width="48">
                                <template #trigger>
                                    <button class="relative p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                        <span class="sr-only">View notifications</span>
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <span v-if="$page.props.auth.notifications.length > 0" class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
                                    </button>
                                </template>

                                <template #content>
                                    <div class="px-4 py-2 text-xs text-gray-500 border-b">
                                        التنبيهات
                                    </div>

                                    <div v-if="$page.props.auth.notifications.length > 0">
                                        <DropdownLink 
                                            v-for="notification in $page.props.auth.notifications" 
                                            :key="notification.id" 
                                            :href="`/client/dashboard`" 
                                            class="text-right text-sm border-b last:border-0"
                                        >
                                            {{ notification.data.message }}
                                            <br>
                                            <span class="text-xs text-gray-400">{{ new Date(notification.created_at).toLocaleDateString('ar-SA') }}</span>
                                        </DropdownLink>
                                    </div>
                                    <div v-else class="px-4 py-4 text-sm text-center text-gray-500">
                                        لا توجد تنبيهات جديدة
                                    </div>
                                </template>
                            </Dropdown>
                        </div>

                        <div class="ml-3 relative flex items-center gap-4">
                            <span class="text-sm text-gray-500">مرحباً، {{ $page.props.auth.user.name }}</span>
                            <Link :href="route('logout')" method="post" as="button" class="text-sm text-red-500 hover:text-red-700 font-medium">
                                خروج
                            </Link>
                        </div>
                    </div>
                    
                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center sm:hidden">
                         <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div :class="{'block': showingNavigationDropdown, 'hidden': !showingNavigationDropdown}" class="sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <Link href="/client/dashboard" class="block pl-3 pr-4 py-2 border-l-4 border-primary text-base font-medium text-primary bg-primary/5 focus:outline-none focus:text-primary focus:bg-primary/10 transition duration-150 ease-in-out">
                        مشاريعي
                    </Link>
                    <Link href="/profile" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">
                        الملف الشخصي
                    </Link>
                     <Link :href="route('logout')" method="post" as="button" class="block w-full text-right pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-red-600 hover:text-red-800 hover:bg-red-50 hover:border-red-300 focus:outline-none focus:text-red-800 focus:bg-red-50 focus:border-red-300 transition duration-150 ease-in-out">
                        خروج
                    </Link>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="py-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <slot />
            </div>
        </main>
    </div>
</template>
