<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

defineProps({
    projects: Array,
});
</script>

<template>
    <Head :title="trans['Portfolio'] || 'أعمالنا'" />

    <div class="bg-gray-50 dark:bg-gray-900 text-dark font-sans selection:bg-primary selection:text-white" :dir="$page.props.locale === 'ar' ? 'rtl' : 'ltr'">
        <Navbar />

        <PageHeader 
            :title="trans['Portfolio Title'] || 'معرض الأعمال'" 
            :subtitle="trans['Portfolio Subtitle'] || 'نستعرض لكم بفخر مجموعة من مشاريعنا الناجحة'"
            backgroundImage="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: trans['Home'] || 'الرئيسية', url: '/' },
                { label: trans['Portfolio'] || 'أعمالنا' }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <Link 
                    v-for="project in projects" 
                    :key="project.id"
                    :href="`/portfolio/${project.id}`"
                    class="group relative rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 block bg-white dark:bg-gray-800"
                >
                    <div class="aspect-[4/3] relative overflow-hidden bg-gray-100 dark:bg-gray-900">
                        <img 
                            :src="project.image" 
                            :alt="project.title" 
                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700"
                        />
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-8">
                            <span class="text-primary text-sm font-bold mb-2 translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-100">{{ project.category_name }}</span>
                            <h3 class="text-white text-2xl font-bold font-heading mb-1 translate-y-4 group-hover:translate-y-0 transition-transform duration-500 delay-200">{{ project.title }}</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-dark dark:text-white mb-2 group-hover:text-primary transition-colors">{{ project.title }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2">{{ project.description }}</p>
                    </div>
                </Link>
            </div>
            
            <!-- Pagination Placeholder -->
            <div class="mt-16 flex justify-center">
                 <button class="px-6 py-3 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-dark dark:hover:text-white transition-colors">
                    {{ trans['Read More'] || 'تحميل المزيد' }}
                 </button>
            </div>
        </main>

        <Footer />
    </div>
</template>
