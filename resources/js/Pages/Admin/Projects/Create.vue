<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';

defineProps({
    clients: Array,
    services: Array,
});

const form = useForm({
    name: '',
    user_id: '',
    service_id: '',
    status: 'pending',
    start_date: '',
    end_date: '',
    details: '',
});

const submit = () => {
    form.post('/admin/projects');
};
</script>

<template>
    <Head title="إضافة مشروع جديد" />

    <AdminLayout>
        <div class="mb-8">
             <h2 class="text-xl font-bold text-dark mb-2">إضافة مشروع جديد</h2>
             <p class="text-gray-500 text-sm">أدخل تفاصيل المشروع الجديد لربطه مع العميل</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-3xl">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">اسم المشروع</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white"
                        placeholder="مثال: تصميم متجر إلكتروني"
                    />
                    <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Client -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">العميل</label>
                        <select 
                            v-model="form.user_id" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white"
                        >
                            <option value="">اختر العميل</option>
                            <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
                        </select>
                        <div v-if="form.errors.user_id" class="text-red-500 text-xs mt-1">{{ form.errors.user_id }}</div>
                    </div>

                    <!-- Service -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">الخدمة</label>
                        <select 
                            v-model="form.service_id" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white"
                        >
                            <option value="">اختر الخدمة</option>
                             <option v-for="service in services" :key="service.id" :value="service.id">{{ service.name }}</option>
                        </select>
                        <div v-if="form.errors.service_id" class="text-red-500 text-xs mt-1">{{ form.errors.service_id }}</div>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Start Date -->
                     <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ البدء</label>
                        <input 
                            v-model="form.start_date" 
                            type="date" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white"
                        />
                         <div v-if="form.errors.start_date" class="text-red-500 text-xs mt-1">{{ form.errors.start_date }}</div>
                    </div>

                    <!-- End Date -->
                     <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تاريخ التسليم (المتوقع)</label>
                        <input 
                            v-model="form.end_date" 
                            type="date" 
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white"
                        />
                        <div v-if="form.errors.end_date" class="text-red-500 text-xs mt-1">{{ form.errors.end_date }}</div>
                    </div>
                </div>

                <!-- Status -->
                <div>
                     <label class="block text-sm font-medium text-gray-700 mb-2">حالة المشروع</label>
                     <div class="flex gap-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" v-model="form.status" value="pending" class="text-primary focus:ring-primary" />
                            <span class="text-sm text-gray-600">قيد الانتظار</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" v-model="form.status" value="processing" class="text-primary focus:ring-primary" />
                             <span class="text-sm text-gray-600">جاري التنفيذ</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" v-model="form.status" value="completed" class="text-primary focus:ring-primary" />
                             <span class="text-sm text-gray-600">مكتمل</span>
                        </label>
                         <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" v-model="form.status" value="cancelled" class="text-primary focus:ring-primary" />
                             <span class="text-sm text-gray-600">ملغي</span>
                        </label>
                     </div>
                      <div v-if="form.errors.status" class="text-red-500 text-xs mt-1">{{ form.errors.status }}</div>
                </div>

                <!-- Details -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">تفاصيل إضافية</label>
                    <textarea 
                        v-model="form.details" 
                        rows="4" 
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-primary focus:ring-1 focus:ring-primary outline-none transition-colors bg-gray-50 focus:bg-white resize-none"
                        placeholder="اكتب أي ملاحظات أو تفاصيل حول المشروع..."
                    ></textarea>
                     <div v-if="form.errors.details" class="text-red-500 text-xs mt-1">{{ form.errors.details }}</div>
                </div>
                
                <div class="pt-4 flex items-center justify-end gap-4">
                     <Link href="/admin/projects" class="text-gray-500 hover:text-dark font-medium">إلغاء</Link>
                     <button 
                        type="submit" 
                        class="px-8 py-3 bg-primary text-white font-bold rounded-xl shadow-lg hover:bg-orange-600 transition-all disabled:opacity-50"
                        :disabled="form.processing"
                    >
                        حفظ المشروع
                    </button>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>
