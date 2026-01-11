<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

defineProps({
    project: Object,
});
</script>

<template>
    <Head :title="project.title" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            :title="project.title" 
            backgroundImage="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'أعمالنا', url: '/portfolio' },
                { label: project.title }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="grid lg:grid-cols-12 gap-12">
                <!-- Project Details Sidebar -->
                <div class="lg:col-span-4 order-2 lg:order-1">
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 sticky top-28">
                        <h3 class="text-xl font-bold font-heading mb-6 border-b border-gray-100 pb-4">تفاصيل المشروع</h3>
                        
                        <div class="space-y-6">
                            <div>
                                <span class="block text-sm text-gray-500 mb-1">العميل</span>
                                <span class="font-bold text-dark">{{ project.client }}</span>
                            </div>
                            <div>
                                <span class="block text-sm text-gray-500 mb-1">التصنيف</span>
                                <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-bold">
                                    {{ project.category_name }}
                                </span>
                            </div>
                            <div>
                                <span class="block text-sm text-gray-500 mb-1">تاريخ الإنجاز</span>
                                <span class="font-bold text-dark">{{ project.date }}</span>
                            </div>
                        </div>

                        <div class="mt-8 pt-8 border-t border-gray-100">
                             <h4 class="font-bold mb-4">هل أعجبك هذا العمل؟</h4>
                             <Link href="/contact" class="block w-full py-3 bg-primary text-white text-center font-bold rounded-xl hover:bg-orange-600 transition-colors shadow-lg shadow-orange-500/20">
                                اطلب مشروعك الآن
                             </Link>
                        </div>
                    </div>
                </div>

                <!-- Main Content & Gallery -->
                <div class="lg:col-span-8 order-1 lg:order-2 space-y-12">
                    <!-- Main Image -->
                    <div class="rounded-3xl overflow-hidden shadow-soft-lg">
                        <img :src="project.image" :alt="project.title" class="w-full h-auto" />
                    </div>

                    <!-- Description -->
                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                        <h2 class="text-2xl font-bold font-heading mb-4">عن المشروع</h2>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            {{ project.description }}
                        </p>
                    </div>

                    <!-- Gallery Grid -->
                    <div v-if="project.gallery && project.gallery.length > 0">
                        <h3 class="text-2xl font-bold font-heading mb-6">معرض الصور</h3>
                        <div class="grid gap-6">
                            <div v-for="(image, index) in project.gallery" :key="index" class="rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                                <img :src="image" class="w-full h-auto" alt="Project screenshot" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>
