<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: String,
    subtitle: String,
    breadcrumbs: Array, // [{ label: 'Home', url: '/' }, { label: 'Current' }]
    backgroundImage: {
        type: String,
        default: null
    }
});
</script>

<template>
    <div class="relative min-h-[400px] flex items-center pt-24 pb-16 overflow-hidden bg-dark">
        <!-- Background Image Layer -->
        <div v-if="backgroundImage" class="absolute inset-0 z-0">
            <img 
                :src="backgroundImage" 
                class="w-full h-full object-cover opacity-40 mix-blend-luminosity"
                alt=""
            >
            <div class="absolute inset-0 bg-gradient-to-b from-dark/80 via-dark/60 to-dark/90"></div>
        </div>

        <!-- Decorative Elements for variation when no image is present -->
        <div v-else class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary/20 rounded-full blur-[120px] -mr-40 -mt-40"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary/10 rounded-full blur-[100px] -ml-20 -mb-20"></div>
        </div>

        <!-- Pattern Overlay -->
        <div class="absolute inset-0 z-[1] bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-[0.15] pointer-events-none mix-blend-overlay"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10 w-full">
            <nav class="flex mb-6 text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-2 space-x-reverse">
                    <li v-for="(crumb, index) in breadcrumbs" :key="index" class="inline-flex items-center">
                        <template v-if="index > 0">
                            <svg class="w-4 h-4 text-gray-500 mx-2 transform rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </template>
                        <Link v-if="crumb.url" :href="crumb.url" class="text-gray-400 hover:text-primary transition-colors duration-300">
                            {{ crumb.label }}
                        </Link>
                        <span v-else class="text-white font-medium">{{ crumb.label }}</span>
                    </li>
                </ol>
            </nav>

            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-6xl font-bold font-heading text-white mb-6 leading-tight drop-shadow-sm">
                    {{ title }}
                </h1>
                <div v-if="subtitle" class="w-20 h-1.5 bg-primary mb-6 rounded-full shadow-lg shadow-primary/20"></div>
                <p v-if="subtitle" class="text-xl text-gray-300 leading-relaxed drop-shadow-sm">
                    {{ subtitle }}
                </p>
            </div>
        </div>
    </div>
</template>
