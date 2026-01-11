<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const isVisible = ref(false);
const sectionRef = ref(null);

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        isVisible.value = true;
                    }, 100);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '-50px' }
    );

    if (sectionRef.value) {
        observer.observe(sectionRef.value);
    }
});

const stats = computed(() => [
    {
        number: '+500',
        label: trans.value['Successful Project'] || 'مشروع ناجح',
        icon: 'target',
        color: 'primary',
        description: 'مشاريع مكتملة بنجاح'
    },
    {
        number: '98%',
        label: trans.value['Client Satisfaction'] || 'رضا العملاء',
        icon: 'star',
        color: 'secondary',
        description: 'معدل رضا العملاء'
    },
    {
        number: '+50',
        label: trans.value['Expert Professional'] || 'خبير محترف',
        icon: 'user',
        color: 'primary',
        description: 'خبير في الفريق'
    },
    {
        number: '24/7',
        label: 'دعم مستمر',
        icon: 'headset',
        color: 'secondary',
        description: 'دعم فني على مدار الساعة'
    }
]);
</script>

<template>
    <section 
        ref="sectionRef"
        class="py-20 lg:py-28 bg-gradient-to-br from-white via-gray-50 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden"
    >
        <!-- Background Decorations -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl -ml-48 -mb-48"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/3 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div 
                class="text-center mb-16 transition-all duration-1000"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-bold tracking-wider uppercase mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    إنجازاتنا بالأرقام
                </div>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading text-dark dark:text-white mb-6 leading-tight">
                    أرقام تعكس جودة عملنا
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary mx-auto rounded-full"></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div
                    v-for="(stat, index) in stats"
                    :key="index"
                    class="group relative bg-white dark:bg-gray-800 rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 border border-gray-100 dark:border-gray-700/50 overflow-hidden"
                    :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    :style="{ transitionDelay: `${index * 150}ms` }"
                >
                    <!-- Gradient Background on Hover -->
                    <div 
                        class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                        :class="stat.color === 'primary' ? 'bg-gradient-to-br from-primary/10 to-primary/5' : 'bg-gradient-to-br from-secondary/10 to-secondary/5'"
                    ></div>

                    <!-- Icon -->
                    <div class="relative mb-6">
                        <div class="w-16 h-16 lg:w-20 lg:h-20 mx-auto flex items-center justify-center rounded-2xl transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-500"
                             :class="stat.color === 'primary' ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary'">
                            <!-- Target Icon -->
                            <svg v-if="stat.icon === 'target'" class="w-10 h-10 lg:w-12 lg:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="6" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <!-- Star Icon -->
                            <svg v-else-if="stat.icon === 'star'" class="w-10 h-10 lg:w-12 lg:h-12" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <!-- User Icon -->
                            <svg v-else-if="stat.icon === 'user'" class="w-10 h-10 lg:w-12 lg:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <!-- Headset Icon -->
                            <svg v-else-if="stat.icon === 'headset'" class="w-10 h-10 lg:w-12 lg:h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Number -->
                    <div 
                        class="text-4xl lg:text-5xl xl:text-6xl font-bold font-heading mb-3 transform group-hover:scale-110 transition-transform duration-300"
                        :class="stat.color === 'primary' ? 'text-primary' : 'text-secondary'"
                    >
                        {{ stat.number }}
                    </div>

                    <!-- Label -->
                    <div class="text-lg lg:text-xl font-bold text-dark dark:text-white mb-2 group-hover:text-primary dark:group-hover:text-primary transition-colors duration-300">
                        {{ stat.label }}
                    </div>

                    <!-- Description -->
                    <div class="text-sm text-gray-500 dark:text-gray-400">
                        {{ stat.description }}
                    </div>

                    <!-- Decorative Corner -->
                    <div 
                        class="absolute bottom-0 right-0 w-24 h-24 rounded-tl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                        :class="stat.color === 'primary' ? 'bg-primary/10' : 'bg-secondary/10'"
                    ></div>

                    <!-- Animated Border -->
                    <div 
                        class="absolute inset-0 rounded-3xl border-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                        :class="stat.color === 'primary' ? 'border-primary/30' : 'border-secondary/30'"
                    ></div>
                </div>
            </div>
        </div>
    </section>
</template>

