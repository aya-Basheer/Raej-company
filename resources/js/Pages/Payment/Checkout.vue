<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import PageHeader from '@/Components/PageHeader.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'; // Or ClientLayout depending on context

const props = defineProps({
    service: Object,
    plan_name: String,
    amount: [String, Number],
});

const form = useForm({
    amount: props.amount,
    service_id: props.service ? props.service.id : null,
    card_name: '',
    card_number: '',
    expiry: '',
    cvc: '',
});

const processing = ref(false);

const submit = () => {
    processing.value = true;
    form.post(route('payment.process'), {
        onFinish: () => processing.value = false,
    });
};
</script>

<template>
    <Head title="إتمام الطلب" />

    <div class="bg-gray-50 min-h-screen font-sans" dir="rtl">
        <PageHeader 
            title="إتمام الطلب" 
            subtitle="انت على بعد خطوة واحدة من بدء رحلتك التقنية معنا"
            backgroundImage="https://images.unsplash.com/photo-1556742044-3c52d6e88c62?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'إتمام الطلب' }
            ]"
        />

        <main class="py-12 px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
            <div class="max-w-3xl mx-auto">
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">

                    <div class="p-8">
                        <div class="mb-8 p-4 bg-orange-50 rounded-xl border border-orange-100 flex justify-between items-center">
                            <div>
                                <h3 class="font-bold text-dark text-lg">{{ plan_name }}</h3>
                                <p class="text-gray-500 text-sm" v-if="service">{{ service.name }}</p>
                            </div>
                            <div class="text-2xl font-bold text-primary">{{ amount }} ر.س</div>
                        </div>

                        <form @submit.prevent="submit" class="space-y-6">
                            <!-- Mock Card Fields -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">الاسم على البطاقة</label>
                                <input v-model="form.card_name" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary outline-none" placeholder="الاسم كما يظهر على البطاقة" required>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">رقم البطاقة</label>
                                <input v-model="form.card_number" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary outline-none" placeholder="0000 0000 0000 0000" required>
                            </div>

                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ الانتهاء</label>
                                    <input v-model="form.expiry" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary outline-none" placeholder="MM/YY" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">رمز التحقق (CVC)</label>
                                    <input v-model="form.cvc" type="text" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary outline-none" placeholder="123" required>
                                </div>
                            </div>

                            <div class="pt-6">
                                <button type="submit" class="w-full bg-primary text-white font-bold py-4 rounded-xl shadow-lg hover:bg-orange-600 transition-all flex justify-center items-center gap-2" :disabled="processing">
                                    <svg v-if="processing" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>{{ processing ? 'جاري المعالجة...' : `دفع ${amount} ر.س` }}</span>
                                </button>
                                <p class="text-center text-gray-400 text-xs mt-4">هذه صفحة دفع تجريبية آمنة. لن يتم خصم أي مبالغ حقيقية.</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
