<script setup>
import { Head, Link } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

defineProps({
    post: Object,
});
</script>

<template>
    <Head :title="post.title" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            :title="post.title" 
            :subtitle="`${post.author} • ${post.date}`"
            backgroundImage="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'المدونة', url: '/blog' },
                { label: post.title }
            ]"
        />

        <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-20 pb-20">
            <!-- Featured Image -->
            <div class="rounded-3xl overflow-hidden shadow-2xl mb-12">
                <img :src="post.image" :alt="post.title" class="w-full h-auto" />
            </div>

            <!-- Content -->
            <article class="bg-white p-8 md:p-12 rounded-3xl shadow-sm border border-gray-100 prose prose-lg prose-orange max-w-none">
                <p class="lead text-xl text-gray-600 font-medium mb-8">
                    {{ post.excerpt }}
                </p>
                
                <div v-html="post.content" class="text-gray-700 leading-loose"></div>
            </article>

            <!-- Share & Author -->
            <div class="mt-12 bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col md:flex-row items-center justify-between gap-6">
                 <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-gray-200 rounded-full overflow-hidden">
                         <img :src="`https://ui-avatars.com/api/?name=${post.author}&background=random`" alt="Author" />
                    </div>
                    <div>
                        <span class="block text-sm text-gray-500">الكاتب</span>
                        <span class="font-bold text-dark">{{ post.author }}</span>
                    </div>
                 </div>

                 <div class="flex gap-4">
                    <button class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center hover:bg-blue-500 hover:text-white transition-colors">
                        <span class="sr-only">Share on Twitter</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path></svg>
                    </button>
                    <button class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center hover:bg-blue-700 hover:text-white transition-colors">
                        <span class="sr-only">Share on Facebook</span>
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </button>
                 </div>
            </div>
        </main>

        <Footer />
    </div>
</template>
