<script setup>
import { Head } from '@inertiajs/vue3';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';
import PricingCard from '@/Components/PricingCard.vue';

defineProps({
    packages: Array,
});
</script>

<template>
    <Head title="الأسعار والباقات" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary selection:text-white" dir="rtl">
        <Navbar />

        <PageHeader 
            title="خطط تناسب طموحك" 
            subtitle="اختر الباقة التي تناسب حجم مشروعك واحتياجاتك التقنية"
            backgroundImage="https://images.unsplash.com/photo-1454165833767-131ef218827f?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: 'الرئيسية', url: '/' },
                { label: 'الأسعار' }
            ]"
        />

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <!-- Packages Grid -->
            <div class="grid md:grid-cols-3 gap-8 items-start">
                <PricingCard 
                    v-for="(pkg, index) in packages" 
                    :key="index"
                    v-bind="pkg"
                />
            </div>

            <!-- FAQ Section -->
            <div class="mt-24 max-w-3xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-2xl font-bold font-heading mb-4">أسئلة شائعة</h2>
                    <p class="text-gray-500">كل ما تحتاج معرفته عن آلية العمل والدفع</p>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg mb-2">هل يمكنني طلب خدمة مخصصة؟</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">نعم، بالتأكيد. يمكنك التواصل معنا لتحديد احتياجاتك بدقة وسنقوم بتقديم عرض سعر مخصص لك.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg mb-2">ما هي طرق الدفع المتاحة؟</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">نقب الدفع عبر التحويل البنكي، مدى، وفيزا/ماستركارد. كما نوفر خيارات دفع على دفعات للمشاريع الكبيرة.</p>
                    </div>
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <h3 class="font-bold text-lg mb-2">كم مدة التنفيذ المتوقعة؟</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">تختلف المدة حسب حجم المشروع، ولكن الباقات الأساسية تستغرق عادة من 5-10 أيام عمل.</p>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>
