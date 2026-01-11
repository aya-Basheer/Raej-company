<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';
import ServiceCard from '@/Components/ServiceCard.vue';

defineProps({
    services: Array,
});
</script>

<template>
    <Head title="خدماتنا" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            title="خدماتنا" 
            subtitle="حلول تقنية وإبداعية متكاملة مصممة لنمو أعمالك"
            backgroundImage="https://images.unsplash.com/photo-1519389950473-47ba027788c0?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'الخدمات' }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <ServiceCard 
                    v-for="service in services" 
                    :key="service.slug"
                    :title="service.title" 
                    :description="service.description"
                    :route="`/services/${service.slug}`"
                >
                    <template #icon>
                        <svg v-if="service.icon === 'branding'" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" /></svg>
                        <svg v-else-if="service.icon === 'dev'" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" /></svg>
                        <svg v-else class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                    </template>
                </ServiceCard>
            </div>
            
            <!-- Process Section -->
            <div class="mt-20">
                <div class="text-center mb-16">
                    <span class="text-secondary font-bold text-sm tracking-wider uppercase mb-2 block">كيف نعمل؟</span>
                    <h2 class="text-3xl font-bold font-heading text-dark">رحلة مشروعك معنا</h2>
                </div>
                
                <div class="grid md:grid-cols-4 gap-8 relative">
                    <!-- Connector Line (Desktop) -->
                    <div class="hidden md:block absolute top-1/2 left-0 w-full h-0.5 bg-gray-200 -z-10 transform -translate-y-1/2"></div>
                    
                    <div v-for="(step, index) in steps" :key="index" class="bg-gray-50 md:bg-transparent p-6 rounded-2xl md:p-0 text-center relative group">
                        <div class="w-16 h-16 mx-auto bg-white border-2 border-primary rounded-full flex items-center justify-center text-primary font-bold text-xl mb-4 shadow-sm group-hover:bg-primary group-hover:text-white transition-colors duration-300 relative z-10">
                            {{ index + 1 }}
                        </div>
                        <h3 class="font-bold text-lg mb-2">{{ step.title }}</h3>
                        <p class="text-sm text-gray-500">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>

<script>
const steps = [
    { title: 'التخطيط والتحليل', desc: 'نفهم احتياجاتك ونضع خطة عمل دقيقة.' },
    { title: 'التصميم والإبداع', desc: 'نبتكر حلولاً وتصاميم تعكس هويتك.' },
    { title: 'التطوير والتنفيذ', desc: 'نحول التصاميم إلى واقع بأعلى جودة.' },
    { title: 'الإطلاق والدعم', desc: 'نطلق مشروعك ونقف بجانبك للدعم.' }
];
</script>
