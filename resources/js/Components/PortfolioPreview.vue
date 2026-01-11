<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import project1Img from '../../images/portfolio/project_1.png';
import project2Img from '../../images/portfolio/project_2.png';
import project3Img from '../../images/portfolio/project_3.png';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const activeTab = ref('all');
const isVisible = ref(false);
const sectionRef = ref(null);

const categories = computed(() => [
    { id: 'all', name: trans.value['All'] || 'الكل' },
    { id: 'branding', name: trans.value['Branding'] || 'هوية بصرية' },
    { id: 'web', name: trans.value['Web Apps'] || 'مواقع وتطبيقات' },
    { id: 'marketing', name: trans.value['Marketing'] || 'تسويق' },
]);

const projects = computed(() => [
    {
        id: 1,
        title: trans.value['Project 1 Title'] || 'متجر الجوهرة',
        category: 'web',
        categoryName: trans.value['Web Apps'] || 'مواقع وتطبيقات',
        image: project1Img,
        description: trans.value['Project 1 Desc'] || 'وصف المشروع'
    },
    {
        id: 2,
        title: trans.value['Project 2 Title'] || 'هوية نماء',
        category: 'branding',
        categoryName: trans.value['Branding'] || 'هوية بصرية',
        image: project2Img,
        description: trans.value['Project 2 Desc'] || 'وصف المشروع'
    },
    {
        id: 3,
        title: trans.value['Project 3 Title'] || 'حملة العيد',
        category: 'marketing',
        categoryName: trans.value['Marketing'] || 'تسويق',
        image: project3Img,
        description: trans.value['Project 3 Desc'] || 'وصف المشروع'
    },
]);

const filteredProjects = () => {
    if (activeTab.value === 'all') return projects.value;
    return projects.value.filter(p => p.category === activeTab.value);
};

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

    if (sectionRef.value) {
        observer.observe(sectionRef.value);
    }
});
</script>

<template>
    <section 
        ref="sectionRef"
        class="py-24 lg:py-32 bg-gradient-to-b from-white via-gray-50/30 to-white dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden"
        id="portfolio"
    >
        <!-- Background Decorations -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -ml-48 -mt-48"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl -mr-48 -mb-48"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div 
                class="text-center mb-20 transition-all duration-1000"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary/10 text-secondary text-sm font-bold tracking-wider uppercase mb-6">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    {{ trans['Portfolio Title'] || 'معرض أعمالنا' }}
                </div>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading text-dark dark:text-white mb-6 leading-tight">
                    {{ trans['Portfolio Subtitle'] || 'مشاريع نفتخر بها' }}
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary mx-auto rounded-full mb-6"></div>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    {{ trans['Portfolio Desc'] || 'اكتشف مجموعة من مشاريعنا المميزة التي نفذناها لعملائنا' }}
                </p>
            </div>

            <!-- Tabs -->
            <div 
                class="flex justify-center flex-wrap gap-4 mb-16 transition-all duration-1000 delay-200"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <button 
                    v-for="cat in categories" 
                    :key="cat.id"
                    @click="activeTab = cat.id"
                    class="group relative px-6 py-3 rounded-full font-semibold text-sm lg:text-base transition-all duration-300 overflow-hidden"
                    :class="[
                        activeTab === cat.id 
                        ? 'bg-gradient-to-r from-primary to-primary-dark text-white shadow-lg shadow-primary/30 scale-105' 
                        : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 hover:border-primary/30'
                    ]"
                >
                    <span class="relative z-10">{{ cat.name }}</span>
                    <div 
                        v-if="activeTab === cat.id"
                        class="absolute inset-0 bg-gradient-to-r from-primary via-primary-dark to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-300"
                    ></div>
                </button>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                <div 
                    v-for="(project, index) in filteredProjects()" 
                    :key="project.id"
                    class="group relative rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-700 hover:-translate-y-3"
                    :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    :style="{ transitionDelay: `${index * 150}ms` }"
                >
                    <!-- Image Container -->
                    <div class="aspect-[4/3] relative overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-900">
                        <img 
                            :src="project.image" 
                            :alt="project.title" 
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                        />
                        
                        <!-- Gradient Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        
                        <!-- Content Overlay -->
                        <div class="absolute inset-0 flex flex-col justify-end p-6 lg:p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                            <!-- Category Badge -->
                            <div class="mb-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">
                                <span class="inline-block px-4 py-2 rounded-full bg-primary text-white text-xs font-bold tracking-wider uppercase backdrop-blur-sm">
                                    {{ project.categoryName }}
                                </span>
                            </div>
                            
                            <!-- Title -->
                            <h3 class="text-white text-2xl lg:text-3xl font-bold font-heading mb-2 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">
                                {{ project.title }}
                            </h3>
                            
                            <!-- Description -->
                            <p class="text-gray-200 text-sm lg:text-base leading-relaxed transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-300 line-clamp-2">
                                {{ project.description }}
                            </p>
                        </div>

                        <!-- Hover Border Glow -->
                        <div class="absolute inset-0 border-2 border-primary/0 group-hover:border-primary/50 rounded-3xl transition-all duration-500 pointer-events-none"></div>
                    </div>
                </div>
            </div>
            
            <!-- CTA Button -->
            <div 
                class="text-center mt-16 transition-all duration-1000 delay-500"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <Link 
                    href="/portfolio" 
                    class="group inline-flex items-center justify-center gap-3 px-10 py-4 border-2 border-primary text-primary dark:text-primary-400 font-bold text-lg rounded-2xl hover:bg-primary hover:text-white transition-all duration-300 shadow-lg hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-1"
                >
                    <span>{{ trans['See All Works'] || 'شاهد جميع الأعمال' }}</span>
                    <svg class="w-6 h-6 transform rotate-180 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </Link>
            </div>
        </div>
    </section>
</template>
