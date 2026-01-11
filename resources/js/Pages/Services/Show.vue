<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

defineProps({
    service: Object,
});
</script>

<template>
    <Head :title="service.title" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            :title="service.title" 
            backgroundImage="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'الخدمات', url: '/services' },
                { label: service.title }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                        <h2 class="text-2xl font-bold font-heading mb-6">عن الخدمة</h2>
                        <p class="text-gray-600 leading-relaxed text-lg mb-8">
                            {{ service.description }}
                        </p>
                        
                        <h3 class="text-xl font-bold font-heading mb-4">مميزات الخدمة</h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div v-for="(feature, index) in service.features" :key="index" class="flex items-start gap-3">
                                <div class="mt-1 w-5 h-5 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="text-gray-700 font-medium">{{ feature }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Content Placeholder (e.g. Gallery or FAQ) -->
                    <div class="bg-primary/5 p-8 rounded-3xl border border-primary/10">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                            <div>
                                <h3 class="text-xl font-bold font-heading text-dark mb-2">هل لديك متطلبات خاصة؟</h3>
                                <p class="text-gray-600">نحن هنا لتصميم حل مخصص يناسب احتياجات مشروعك بدقة.</p>
                            </div>
                            <Link href="/contact" class="px-6 py-3 bg-primary text-white font-bold rounded-xl hover:bg-orange-600 transition-colors whitespace-nowrap">
                                تواصل معنا
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-8">
                    <!-- Sticky Pricing/CTA Card -->
                    <div class="bg-white p-8 rounded-3xl shadow-soft border border-gray-100 sticky top-28">
                        <div class="text-center mb-6">
                            <span class="text-gray-500 text-sm">يبدأ السعر من</span>
                            <div class="text-3xl font-bold text-primary font-heading mt-2">
                                {{ service.price_start }} <span class="text-base font-normal text-gray-500">ريال</span>
                            </div>
                        </div>

                        <Link href="/contact" class="block w-full py-4 bg-dark text-white text-center font-bold rounded-xl hover:bg-gray-800 transition-colors mb-4 shadow-lg shadow-gray-200">
                            اطلب الخدمة الآن
                        </Link>
                        
                        <div class="text-center">
                            <p class="text-xs text-gray-400 mb-4">أو تواصل معنا مباشرة عبر</p>
                            <a href="#" class="inline-flex items-center gap-2 text-secondary font-bold hover:underline">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                                واتساب
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>
