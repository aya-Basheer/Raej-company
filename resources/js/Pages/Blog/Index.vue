<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';
import BlogCard from '@/Components/BlogCard.vue';

defineProps({
    posts: Array,
});
</script>

<template>
    <Head title="المدونة" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            title="المدونة" 
            subtitle="مقالات ورؤى في عالم التصميم، البرمجة، والتسويق"
            backgroundImage="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'المدونة' }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <!-- Categories (Placeholder) -->
            <div class="flex flex-wrap gap-4 mb-12 justify-center">
                <button class="px-6 py-2 rounded-full bg-primary text-white font-medium shadow-lg shadow-orange-500/20">الكل</button>
                <button class="px-6 py-2 rounded-full bg-white text-gray-500 border border-gray-200 hover:bg-gray-50 font-medium">تسويق</button>
                <button class="px-6 py-2 rounded-full bg-white text-gray-500 border border-gray-200 hover:bg-gray-50 font-medium">تصميم</button>
                <button class="px-6 py-2 rounded-full bg-white text-gray-500 border border-gray-200 hover:bg-gray-50 font-medium">تقنية</button>
            </div>

            <!-- Posts Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <BlogCard 
                    v-for="post in posts" 
                    :key="post.slug"
                    :post="post"
                />
            </div>

            <!-- Pagination (Placeholder) -->
             <div class="mt-16 flex justify-center">
                 <button class="px-6 py-3 border border-gray-200 rounded-xl text-gray-500 hover:bg-gray-50 hover:text-dark transition-colors">
                    تحميل المزيد
                 </button>
            </div>
        </main>

        <Footer />
    </div>
</template>
