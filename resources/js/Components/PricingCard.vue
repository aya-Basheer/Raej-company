<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: String,
    price: String,
    description: String,
    features: Array,
    isPopular: Boolean,
    cta: String,
});
</script>

<template>
    <div 
        class="relative p-8 bg-white rounded-3xl border transition-all duration-300 flex flex-col h-full"
        :class="[
            isPopular 
            ? 'border-primary shadow-xl scale-105 z-10' 
            : 'border-gray-100 shadow-soft hover:shadow-lg'
        ]"
    >
        <div v-if="isPopular" class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-primary text-white text-sm font-bold px-4 py-1 rounded-full shadow-md">
            الأكثر طلباً
        </div>

        <div class="mb-8 text-center">
            <h3 class="text-xl font-bold font-heading text-dark mb-2">{{ title }}</h3>
            <p class="text-gray-500 text-sm mb-6">{{ description }}</p>
            <div class="flex items-end justify-center gap-1">
                <span class="text-4xl font-bold text-primary font-heading">{{ price }}</span>
                <span class="text-gray-400 mb-1">ريال</span>
            </div>
        </div>

        <ul class="space-y-4 mb-8 flex-grow">
            <li v-for="(feature, index) in features" :key="index" class="flex items-center gap-3 text-sm text-gray-600">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ feature }}
            </li>
        </ul>

        <Link 
            :href="route('checkout', { plan: title, price: price })" 
            class="block w-full py-3 text-center rounded-xl font-bold transition-colors duration-300"
            :class="[
                isPopular 
                ? 'bg-primary text-white hover:bg-primary-dark shadow-lg shadow-primary/20' 
                : 'bg-gray-50 text-dark hover:bg-gray-100'
            ]"
        >
            {{ cta }}
        </Link>
    </div>
</template>
