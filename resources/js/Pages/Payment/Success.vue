<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    order: Object,
});
</script>

<template>
    <Head title="تم الدفع بنجاح" />

    <div class="bg-gray-50 min-h-screen font-sans flex items-center justify-center p-4" dir="rtl">
        <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h1 class="text-2xl font-bold text-dark font-heading mb-2">تم الدفع بنجاح!</h1>
            <p class="text-gray-500 mb-8">شكراً لك. تم استلام طلبك بنجاح وجاري العمل عليه. رقم الطلب: #{{ order.id }}</p>

            <div class="bg-gray-50 rounded-xl p-4 mb-8 text-right text-sm">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500">المبلغ المدفوع:</span>
                    <span class="font-bold text-dark">{{ order.total_amount }} {{ order.currency }}</span>
                </div>
                <div class="flex justify-between mb-2">
                    <span class="text-gray-500">رقم المعاملة:</span>
                    <span class="font-mono text-gray-700">{{ order.transaction_id }}</span>
                </div>
                 <div class="flex justify-between">
                    <span class="text-gray-500">حالة الطلب:</span>
                    <span class="text-green-600 font-bold">مدفوع</span>
                </div>
            </div>

            <div class="space-y-3">
                <Link href="/client/dashboard" class="block w-full bg-primary text-white font-bold py-3 rounded-xl hover:bg-orange-600 transition-colors">
                    الذهاب إلى لوحة التحكم
                </Link>
                <Link href="/" class="block w-full text-gray-500 hover:text-dark font-medium py-2">
                    العودة للرئيسية
                </Link>
            </div>
        </div>
    </div>
</template>
