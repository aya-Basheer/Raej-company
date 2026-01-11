<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    post: Object,
});
</script>

<template>
    <article class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 h-full flex flex-col">
        <!-- Image -->
        <Link :href="`/blog/${post.slug}`" class="block relative overflow-hidden aspect-video">
            <img 
                :src="post.image" 
                :alt="post.title" 
                class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500"
            />
            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-lg text-xs font-bold text-primary shadow-sm">
                {{ post.category }}
            </div>
        </Link>
        
        <!-- Content -->
        <div class="p-6 flex flex-col flex-grow">
            <div class="flex items-center gap-2 text-xs text-gray-400 mb-3">
                <span>{{ post.date }}</span>
                <span>•</span>
                <span>{{ post.author }}</span>
            </div>

            <Link :href="`/blog/${post.slug}`" class="block mb-3">
                <h3 class="text-xl font-bold font-heading text-dark group-hover:text-primary transition-colors line-clamp-2">
                    {{ post.title }}
                </h3>
            </Link>
            
            <p class="text-gray-500 text-sm line-clamp-3 mb-6 flex-grow">
                {{ post.excerpt }}
            </p>

            <Link 
                :href="`/blog/${post.slug}`" 
                class="inline-flex items-center text-primary font-bold text-sm hover:gap-2 transition-all mt-auto"
            >
                اقرأ المزيد
                <svg class="w-4 h-4 mr-1 transform rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
            </Link>
        </div>
    </article>
</template>
