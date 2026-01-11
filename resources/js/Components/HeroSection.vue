<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, onMounted, computed, onUnmounted } from 'vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const isVisible = ref(false);
const mousePosition = ref({ x: 0, y: 0 });

const handleMouseMove = (e) => {
    mousePosition.value = {
        x: (e.clientX / window.innerWidth - 0.5) * 20,
        y: (e.clientY / window.innerHeight - 0.5) * 20,
    };
};

onMounted(() => {
    // Trigger animations after mount
    setTimeout(() => {
        isVisible.value = true;
    }, 100);
    
    window.addEventListener('mousemove', handleMouseMove);
});

onUnmounted(() => {
    window.removeEventListener('mousemove', handleMouseMove);
});
</script>

<template>
    <section class="relative min-h-screen flex items-center overflow-hidden pt-32 pb-20 lg:pt-40 lg:pb-28 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
        <!-- Animated Background Image Layer -->
        <div class="absolute inset-0 z-0">
            <div 
                class="absolute inset-0 transition-transform duration-700 ease-out"
                :style="{ transform: `translate(${mousePosition.x * 0.02}px, ${mousePosition.y * 0.02}px) scale(1.1)` }"
            >
                <img 
                    src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&q=80&w=1920" 
                    class="w-full h-full object-cover opacity-30 mix-blend-soft-light"
                    alt="Brand Growth Background"
                >
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-dark/90 via-dark/60 to-dark/90"></div>
            <!-- Animated Pattern Overlay -->
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-[0.2] mix-blend-overlay animate-pulse"></div>
            
            <!-- Mesh Gradient Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-transparent to-secondary/20"></div>
        </div>

        <!-- Floating Animated Decorations -->
        <div 
            class="absolute top-0 right-0 -mr-20 -mt-20 w-[40rem] h-[40rem] rounded-full bg-primary/20 blur-[140px] animate-pulse pointer-events-none transition-transform duration-1000"
            :style="{ transform: `translate(${mousePosition.x * 0.1}px, ${mousePosition.y * 0.1}px)` }"
        ></div>
        <div 
            class="absolute bottom-0 left-0 -ml-20 -mb-20 w-[35rem] h-[35rem] rounded-full bg-secondary/15 blur-[120px] animate-pulse pointer-events-none transition-transform duration-1000 delay-700"
            :style="{ transform: `translate(${-mousePosition.x * 0.1}px, ${-mousePosition.y * 0.1}px)` }"
        ></div>
        <div 
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[50rem] h-[50rem] rounded-full bg-primary/5 blur-[160px] animate-pulse pointer-events-none transition-transform duration-1500"
            :style="{ transform: `translate(calc(-50% + ${mousePosition.x * 0.05}px), calc(-50% + ${mousePosition.y * 0.05}px))` }"
        ></div>

        <!-- Floating Geometric Shapes -->
        <div 
            class="absolute top-20 left-10 w-20 h-20 border-2 border-primary/30 rounded-lg rotate-45 animate-float pointer-events-none"
            :style="{ animationDelay: '0s', transform: `translate(${mousePosition.x * 0.03}px, ${mousePosition.y * 0.03}px) rotate(45deg)` }"
        ></div>
        <div 
            class="absolute bottom-40 right-20 w-16 h-16 border-2 border-secondary/30 rounded-full animate-float pointer-events-none"
            :style="{ animationDelay: '2s', transform: `translate(${-mousePosition.x * 0.04}px, ${-mousePosition.y * 0.04}px)` }"
        ></div>
        <div 
            class="absolute top-1/3 right-1/4 w-12 h-12 bg-primary/20 rounded-lg rotate-12 animate-float pointer-events-none"
            :style="{ animationDelay: '4s', transform: `translate(${mousePosition.x * 0.02}px, ${mousePosition.y * 0.02}px) rotate(12deg)` }"
        ></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex items-center justify-center">
                <!-- Content Section -->
                <div class="text-center max-w-4xl">
                    <div class="flex flex-col items-center">
                        <!-- Badge -->
                        <div 
                            class="group inline-flex items-center gap-3 px-6 py-3 rounded-full bg-white/10 backdrop-blur-xl border border-white/20 shadow-xl mb-8 transform transition-all duration-1000 ease-out translate-y-12 opacity-0 hover:scale-105 hover:bg-white/15"
                            :class="{ '!translate-y-0 !opacity-100': isVisible }"
                        >
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-secondary"></span>
                            </span>
                            <span class="text-sm font-bold text-gray-200 tracking-wider uppercase">{{ trans['Digital Partner'] || 'شريكك الرقمي' }}</span>
                            <svg class="w-5 h-5 text-secondary transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </div>
                        
                        <!-- Main Heading -->
                        <h1 
                            class="text-5xl sm:text-6xl lg:text-7xl xl:text-8xl font-bold font-heading text-white leading-[1.1] mb-8 transform transition-all duration-1000 delay-200 ease-out translate-y-12 opacity-0"
                            :class="{ '!translate-y-0 !opacity-100': isVisible }"
                        >
                            <span class="block mb-2">{{ trans['Turn Ideas Into'] || 'حول أفكارك إلى' }}</span>
                            <span class="relative inline-block mt-2">
                                <span class="relative z-10 text-transparent bg-clip-text bg-gradient-to-l from-primary via-secondary to-primary bg-[length:200%_100%] animate-gradient-x">
                                    {{ trans['Digital Reality'] || 'واقع رقمي' }}
                                </span>
                                <!-- Animated Underline -->
                                <svg 
                                    class="absolute -bottom-2 right-0 w-full h-6 text-secondary/40 transition-all duration-1000"
                                    :class="{ 'opacity-100': isVisible, 'opacity-0': !isVisible }"
                                    viewBox="0 0 400 20" 
                                    preserveAspectRatio="none"
                                >
                                    <path 
                                        d="M0 15 Q 100 5 200 15 T 400 15" 
                                        fill="none" 
                                        stroke="currentColor" 
                                        stroke-width="3"
                                        stroke-linecap="round"
                                        class="animate-draw"
                                    />
                                </svg>
                            </span>
                        </h1>

                        <!-- Description -->
                        <p 
                            class="text-lg sm:text-xl lg:text-2xl text-gray-300 mb-10 max-w-3xl mx-auto leading-relaxed transform transition-all duration-1000 delay-400 ease-out translate-y-12 opacity-0"
                            :class="{ '!translate-y-0 !opacity-100': isVisible }"
                        >
                            {{ trans['Hero Description'] || 'نحن نقدم حلول رقمية متكاملة تساعدك على النمو والتطور في العصر الرقمي. من التصميم إلى التطوير والتسويق.' }}
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Animated Wavy Bottom Divider -->
        <div class="absolute bottom-0 left-0 w-full overflow-hidden leading-[0] z-20">
            <svg class="relative block w-[calc(100%+1.3px)] h-[120px]" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" fill="#ffffff" class="dark:fill-gray-900"></path>
            </svg>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-30 hidden lg:block animate-bounce">
            <div class="flex flex-col items-center gap-2 text-white/50 hover:text-white transition-colors cursor-pointer">
                <span class="text-xs uppercase tracking-widest font-semibold">اكتشف المزيد</span>
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </div>
    </section>
</template>

<style scoped>
@keyframes float {
    0%, 100% {
        transform: translateY(0px) translateX(0px);
    }
    33% {
        transform: translateY(-20px) translateX(10px);
    }
    66% {
        transform: translateY(10px) translateX(-10px);
    }
}

@keyframes gradient-x {
    0%, 100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

@keyframes draw {
    from {
        stroke-dasharray: 1000;
        stroke-dashoffset: 1000;
    }
    to {
        stroke-dasharray: 1000;
        stroke-dashoffset: 0;
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-gradient-x {
    animation: gradient-x 3s ease infinite;
    background-size: 200% 100%;
}

.animate-draw {
    animation: draw 2s ease-out forwards;
}
</style>
