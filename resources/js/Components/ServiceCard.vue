<script setup>
import { Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

defineProps({
    title: String,
    description: String,
    icon: String,
    route: String,
    highlight: {
        type: String,
        default: ''
    }
});

const isVisible = ref(false);
const cardRef = ref(null);

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        isVisible.value = true;
                    }, 100);
                }
            });
        },
        { threshold: 0.1 }
    );

    if (cardRef.value) {
        observer.observe(cardRef.value);
    }
});
</script>

<template>
    <div 
        ref="cardRef"
        class="group relative h-full bg-white dark:bg-gray-800 rounded-[2rem] border border-gray-100 dark:border-gray-700/50 shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden transform hover:-translate-y-2"
        :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
    >
        <!-- Animated Gradient Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-primary/0 via-primary/0 to-secondary/0 group-hover:from-primary/5 group-hover:via-primary/10 group-hover:to-secondary/10 transition-all duration-700"></div>
        
        <!-- Shine Effect on Hover -->
        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-700">
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
        </div>

        <!-- Decorative Corner Element -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-primary/5 to-transparent rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-secondary/5 to-transparent rounded-tr-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

        <div class="relative z-10 p-8 lg:p-10 flex flex-col h-full">
            <!-- Icon Section with Enhanced Animation -->
            <div class="mb-8">
                <div class="relative inline-block">
                    <!-- Icon Background Glow -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-2xl blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 scale-150"></div>
                    
                    <!-- Icon Container -->
                    <div class="relative w-16 h-16 lg:w-20 lg:h-20 rounded-2xl bg-gradient-to-br from-primary/10 via-primary/5 to-secondary/10 dark:from-primary/20 dark:via-primary/10 dark:to-secondary/20 flex items-center justify-center group-hover:from-primary group-hover:to-secondary group-hover:scale-110 transition-all duration-500 shadow-lg group-hover:shadow-xl group-hover:shadow-primary/30">
                        <div class="transform group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500 text-primary dark:text-primary-400 group-hover:text-white">
                            <slot name="icon">
                                <svg class="w-8 h-8 lg:w-10 lg:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </slot>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="flex-grow">
                <!-- Highlight Badge -->
                <div v-if="highlight" class="inline-block mb-4 px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-bold tracking-wider uppercase group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                    {{ highlight }}
                </div>

                <!-- Title -->
                <h3 class="text-2xl lg:text-3xl font-bold text-dark dark:text-white font-heading mb-4 leading-tight group-hover:text-primary dark:group-hover:text-primary transition-colors duration-300">
                    {{ title }}
                </h3>
                
                <!-- Description -->
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed text-base lg:text-lg mb-8 line-clamp-3">
                    {{ description }}
                </p>
            </div>

            <!-- CTA Link with Enhanced Animation -->
            <div class="mt-auto pt-6 border-t border-gray-100 dark:border-gray-700/50">
                <Link 
                    :href="route || '#'" 
                    class="group/link inline-flex items-center gap-2 text-primary dark:text-primary-400 font-bold text-sm lg:text-base tracking-wide hover:gap-4 transition-all duration-300"
                >
                    <span class="relative">
                        اكتشف المزيد
                        <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-primary group-hover/link:w-full transition-all duration-300"></span>
                    </span>
                    <svg class="w-5 h-5 transform rotate-180 group-hover/link:translate-x-1 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </div>

        <!-- Border Glow Effect -->
        <div class="absolute inset-0 rounded-[2rem] border-2 border-primary/0 group-hover:border-primary/30 transition-all duration-500 pointer-events-none"></div>
    </div>
</template>
