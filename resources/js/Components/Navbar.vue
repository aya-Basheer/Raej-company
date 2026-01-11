<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const isScrolled = ref(false);
const showMobileMenu = ref(false);
const isDark = ref(false);

const handleScroll = () => {
    isScrolled.value = window.scrollY > 20;
};

const toggleDarkMode = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('theme', 'light');
    }
};

onMounted(() => {
    window.addEventListener('scroll', handleScroll);
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});

onUnmounted(() => {
    window.removeEventListener('scroll', handleScroll);
});

const page = usePage();
const trans = computed(() => page.props.translations || {});

const navLinks = computed(() => [
    { name: trans.value['Home'] || 'الرئيسية', url: '/' },
    { name: trans.value['About Us'] || 'من نحن', url: '/about' },
    { name: trans.value['Services'] || 'خدماتنا', url: '/services' },
    { name: trans.value['Portfolio'] || 'أعمالنا', url: '/portfolio' },
    { name: trans.value['Blog'] || 'المدونة', url: '/blog' },
    { name: trans.value['Contact'] || 'اتصل بنا', url: '/contact' },
]);

const currentUrl = computed(() => {
    return page.url || window.location.pathname;
});

const isActiveLink = (url) => {
    const urlPath = currentUrl.value;
    if (url === '/') {
        return urlPath === '/';
    }
    return urlPath === url || urlPath.startsWith(url + '/');
};
</script>

<template>
    <nav 
        class="fixed w-full z-50 transition-all duration-500 font-sans" 
        :class="[
            isScrolled 
                ? 'bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl shadow-xl py-3 border-b border-gray-200/50 dark:border-gray-800/50' 
                : 'bg-gradient-to-b from-white/90 via-white/80 to-transparent dark:from-gray-900/90 dark:via-gray-900/80 py-5'
        ]"
    >
        <!-- Animated Background Gradient -->
        <div 
            v-if="!isScrolled"
            class="absolute inset-0 bg-gradient-to-r from-primary/5 via-transparent to-secondary/5 opacity-50 animate-pulse pointer-events-none"
        ></div>
        
        <!-- Decorative Elements -->
        <div 
            v-if="!isScrolled"
            class="absolute top-0 left-1/4 w-64 h-64 bg-primary/10 rounded-full blur-3xl opacity-30 animate-pulse pointer-events-none"
        ></div>
        <div 
            v-if="!isScrolled"
            class="absolute top-0 right-1/4 w-64 h-64 bg-secondary/10 rounded-full blur-3xl opacity-30 animate-pulse pointer-events-none delay-1000"
        ></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <!-- Logo with Animation -->
                <div class="flex items-center group">
                    <Link 
                        href="/" 
                        class="flex items-center gap-3 transition-all duration-300 hover:scale-105 active:scale-95"
                    >
                        <div class="relative">
                            <div class="absolute inset-0 bg-primary/20 rounded-full blur-lg group-hover:blur-xl transition-all duration-300 opacity-0 group-hover:opacity-100"></div>
                            <ApplicationLogo 
                                class="relative h-11 w-auto fill-current text-primary dark:text-white transition-all duration-300 group-hover:scale-110 group-hover:rotate-6" 
                            />
                        </div>
                        <div class="flex flex-col">
                        <span 
                                class="text-2xl font-bold font-heading bg-gradient-to-r from-primary via-primary to-secondary bg-clip-text text-transparent transition-all duration-300 group-hover:scale-105"
                        >
                            رائج
                        </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400 -mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                Rayyij
                            </span>
                        </div>
                    </Link>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-6 space-x-reverse">
                    <Link 
                        v-for="(link, index) in navLinks" 
                        :key="link.name" 
                        :href="link.url"
                        class="group relative px-4 py-2 text-base font-medium transition-all duration-300 hover:scale-105"
                        :class="[
                            isActiveLink(link.url)
                                ? 'text-primary dark:text-primary' 
                                : 'text-gray-700 dark:text-gray-300 hover:text-primary dark:hover:text-primary',
                            isScrolled ? '' : 'text-gray-800 dark:text-gray-200'
                        ]"
                    >
                        <!-- Animated Underline -->
                        <span 
                            class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary via-secondary to-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-center"
                            :class="isActiveLink(link.url) ? 'scale-x-100' : ''"
                        ></span>
                        
                        <!-- Active Link Indicator -->
                        <span 
                            v-if="isActiveLink(link.url)"
                            class="absolute -left-2 top-1/2 -translate-y-1/2 w-1 h-6 bg-primary rounded-full animate-pulse"
                        ></span>
                        
                        <!-- Link Text with Hover Effect -->
                        <span class="relative inline-block transition-all duration-300 group-hover:translate-y-0.5">
                        {{ link.name }}
                        </span>
                        
                        <!-- Decorative Dot on Hover -->
                        <span class="absolute top-1/2 -right-2 -translate-y-1/2 w-1.5 h-1.5 bg-secondary rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:scale-150"></span>
                    </Link>
                    
                    <div class="flex items-center gap-3 mr-4">
                        <!-- Dark Mode Toggle with Animation -->
                        <button 
                            @click="toggleDarkMode" 
                            class="relative p-2.5 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-300 text-gray-600 dark:text-gray-300 hover:text-primary dark:hover:text-primary hover:scale-110 active:scale-95 group"
                            :title="isDark ? 'Light Mode' : 'Dark Mode'"
                        >
                            <div class="absolute inset-0 bg-primary/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm"></div>
                            <!-- Sun Icon -->
                            <svg 
                                v-if="isDark" 
                                class="relative w-6 h-6 transition-transform duration-500 group-hover:rotate-180" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <!-- Moon Icon -->
                            <svg 
                                v-else 
                                class="relative w-6 h-6 transition-transform duration-500 group-hover:-rotate-12" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                            </svg>
                        </button>

                        <!-- Language Switcher with Animation -->
                        <Link 
                            :href="$page.props.locale === 'ar' ? route('lang.switch', 'en') : route('lang.switch', 'ar')"
                            class="relative p-2.5 rounded-xl transition-all duration-300 hover:text-primary dark:text-gray-300 dark:hover:text-primary hover:scale-110 active:scale-95 group"
                            :class="[isScrolled ? 'text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800' : 'text-gray-800 hover:bg-gray-100/50 dark:hover:bg-gray-800']"
                            :title="$page.props.locale === 'ar' ? 'English' : 'العربية'"
                        >
                            <div class="absolute inset-0 bg-primary/10 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm"></div>
                            <svg 
                                class="relative h-6 w-6 transition-transform duration-300 group-hover:rotate-12" 
                                fill="none" 
                                viewBox="0 0 24 24" 
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </Link>

                        <!-- CTA Button with Creative Design -->
                        <Link 
                            href="/contact"
                            class="group relative px-6 py-2.5 rounded-xl font-semibold text-white overflow-hidden transition-all duration-300 hover:scale-105 active:scale-95 shadow-lg shadow-primary/30 hover:shadow-xl hover:shadow-primary/40"
                        >
                            <!-- Animated Gradient Background -->
                            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary-dark to-primary bg-[length:200%_100%] group-hover:bg-[position:100%_0] transition-all duration-500"></div>
                            
                            <!-- Shine Effect -->
                            <div class="absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                            
                            <!-- Button Text -->
                            <span class="relative flex items-center gap-2">
                            {{ $page.props.translations['Start Project'] ?? 'ابدأ مشروعك' }}
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                            
                            <!-- Animated Border -->
                            <div class="absolute inset-0 rounded-xl border-2 border-primary/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </Link>
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center gap-3">
                     <!-- Dark Mode Toggle (Mobile) -->
                    <button 
                        @click="toggleDarkMode" 
                        class="p-2 rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-300"
                    >
                        <svg 
                            v-if="isDark" 
                            class="w-6 h-6" 
                            fill="none" 
                            viewBox="0 0 24 24" 
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <svg 
                            v-else 
                            class="w-6 h-6" 
                            fill="none" 
                            viewBox="0 0 24 24" 
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                    </button>

                    <!-- Language Switcher (Mobile) -->
                    <Link 
                        :href="$page.props.locale === 'ar' ? route('lang.switch', 'en') : route('lang.switch', 'ar')"
                        class="p-2 rounded-xl text-gray-600 dark:text-gray-300 hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 transition-all duration-300"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </Link>

                    <!-- Mobile Menu Toggle with Animation -->
                    <button 
                        @click="showMobileMenu = !showMobileMenu" 
                        class="relative p-2 rounded-xl text-gray-700 dark:text-gray-300 hover:text-primary hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none transition-all duration-300"
                    >
                        <div class="relative w-6 h-6">
                            <span 
                                class="absolute top-0 left-0 w-6 h-0.5 bg-current transform transition-all duration-300"
                                :class="showMobileMenu ? 'rotate-45 translate-y-2.5' : ''"
                            ></span>
                            <span 
                                class="absolute top-2.5 left-0 w-6 h-0.5 bg-current transition-all duration-300"
                                :class="showMobileMenu ? 'opacity-0' : 'opacity-100'"
                            ></span>
                            <span 
                                class="absolute top-5 left-0 w-6 h-0.5 bg-current transform transition-all duration-300"
                                :class="showMobileMenu ? '-rotate-45 -translate-y-2.5' : ''"
                            ></span>
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu with Slide Animation -->
        <Transition
            enter-active-class="transition-all duration-300 ease-out"
            enter-from-class="opacity-0 -translate-y-4 scale-95"
            enter-to-class="opacity-100 translate-y-0 scale-100"
            leave-active-class="transition-all duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0 scale-100"
            leave-to-class="opacity-0 -translate-y-4 scale-95"
        >
            <div 
                v-if="showMobileMenu" 
                class="md:hidden absolute top-full left-0 right-0 mx-4 mt-2 bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl shadow-2xl rounded-2xl border border-gray-200/50 dark:border-gray-800/50 overflow-hidden"
            >
                <!-- Gradient Header -->
                <div class="bg-gradient-to-r from-primary/10 via-secondary/5 to-primary/10 p-4 border-b border-gray-200/50 dark:border-gray-800/50">
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wider">القائمة</h3>
                </div>
                
                <div class="p-4 space-y-1">
                    <Link 
                        v-for="(link, index) in navLinks" 
                        :key="link.name" 
                        :href="link.url"
                        @click="showMobileMenu = false"
                        class="group relative flex items-center px-4 py-3 rounded-xl text-gray-700 dark:text-gray-300 font-medium transition-all duration-300 hover:bg-primary/10 hover:text-primary dark:hover:text-primary hover:translate-x-2"
                        :class="[
                            isActiveLink(link.url) 
                                ? 'bg-primary/10 text-primary dark:text-primary border-r-4 border-primary' 
                                : ''
                        ]"
                        :style="{ transitionDelay: `${index * 50}ms` }"
                    >
                        <span 
                            v-if="isActiveLink(link.url)"
                            class="absolute right-0 w-1.5 h-8 bg-primary rounded-l-full"
                        ></span>
                        <span class="relative">{{ link.name }}</span>
                        <svg 
                            class="absolute left-4 w-5 h-5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform group-hover:translate-x-1" 
                            fill="none" 
                            viewBox="0 0 24 24" 
                            stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                    
                    <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-800">
                        <Link 
                            href="/contact"
                            @click="showMobileMenu = false"
                            class="block w-full text-center px-6 py-3 rounded-xl bg-gradient-to-r from-primary via-primary-dark to-primary text-white font-semibold hover:shadow-lg hover:shadow-primary/30 transition-all duration-300 hover:scale-[1.02] active:scale-95"
                        >
                            {{ $page.props.translations['Start Project'] ?? 'ابدأ مشروعك' }}
                        </Link>
                    </div>
                </div>
            </div>
        </Transition>
    </nav>
</template>

<style scoped>
@keyframes pulse {
    0%, 100% {
        opacity: 0.3;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.delay-1000 {
    animation-delay: 1s;
}
</style>
