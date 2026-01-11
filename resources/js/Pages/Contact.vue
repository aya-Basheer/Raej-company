<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
});

const submit = () => {
    form.post('/contact', {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <Head title="اتصل بنا" />

    <div class="bg-gray-50 text-dark font-sans selection:bg-primary/30 selection:text-primary-dark" :dir="$page.props.locale === 'ar' ? 'rtl' : 'ltr'">
        <Navbar />

        <PageHeader 
            title="تواصل معنا" 
            subtitle="دعنا نساعدك في تحويل رؤيتك إلى واقع رقمي ملموس. فريقنا جاهز للإجابة على كافة تساؤلاتك."
            backgroundImage="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: trans['Home'] || 'الرئيسية', url: '/' },
                { label: 'اتصل بنا' }
            ]"
        />

        <main class="relative py-24 overflow-hidden min-h-[60vh]">
            <!-- Background Decorative Elements -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full pointer-events-none overflow-hidden z-0">
                <div class="absolute top-[10%] -left-[10%] w-[40%] h-[40%] bg-primary/5 rounded-full blur-[120px]"></div>
                <div class="absolute bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-secondary/5 rounded-full blur-[120px]"></div>
            </div>

            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <div class="grid lg:grid-cols-12 gap-16 items-start">
                    
                    <!-- Side Info Section -->
                    <div class="lg:col-span-5 space-y-12">
                        <div class="space-y-4">
                            <h2 class="text-4xl font-bold font-heading tracking-tight text-dark leading-tight">
                                لنتحدث عن <span class="text-transparent bg-clip-text bg-gradient-to-l from-primary to-secondary">مشروعك القادم</span>
                            </h2>
                            <p class="text-lg text-gray-600 leading-relaxed max-w-md">
                                نحن نؤمن بأن كل مشروع عظيم يبدأ بمحادثة بسيطة. يسعدنا سماع أفكارك ومناقشة كيف يمكننا مساعدتك في تحقيق أهدافك.
                            </p>
                        </div>

                        <div class="grid gap-6">
                            <!-- Contact Cards -->
                            <div class="group p-6 bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-1">الموقع الرسمي</h3>
                                        <p class="text-lg font-bold text-dark">الرياض، المملكة العربية السعودية</p>
                                    </div>
                                </div>
                            </div>

                            <div class="group p-6 bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary group-hover:bg-secondary group-hover:text-white transition-colors duration-300">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-1">البريد الإلكتروني</h3>
                                        <a href="mailto:info@rayyij.com" class="text-lg font-bold text-dark hover:text-primary transition-colors">info@rayyij.com</a>
                                    </div>
                                </div>
                            </div>

                            <div class="group p-6 bg-white rounded-3xl border border-gray-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors duration-300">
                                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-1">اتصل بنا مباشرة</h3>
                                        <a href="tel:+966500000000" class="text-lg font-bold text-dark hover:text-primary transition-colors" dir="ltr">+966 50 000 0000</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Map Preview -->
                        <div class="relative group rounded-[2.5rem] overflow-hidden shadow-2xl h-72 border-4 border-white">
                            <iframe 
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d115995.66619054776!2d46.61928014022808!3d24.72314649557088!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2f03890d489399%3A0xba974d1c98e79fd5!2sRiyadh%20Saudi%20Arabia!5e0!3m2!1sen!2sus!4v1700000000000!5m2!1sen!2sus" 
                                width="100%" height="100%" style="border:0; filter: grayscale(10%) contrast(1.1);" allowfullscreen="" loading="lazy"></iframe>
                            <div class="absolute inset-0 bg-primary/10 pointer-events-none group-hover:bg-transparent transition-colors duration-500"></div>
                        </div>
                    </div>

                    <!-- Contact Form Section -->
                    <div class="lg:col-span-7">
                        <div class="bg-white/80 backdrop-blur-xl p-8 md:p-12 rounded-[2.5rem] shadow-2xl shadow-gray-200/50 border border-white/50 relative overflow-hidden">
                            <!-- Form Subtle Decoration -->
                            <div class="absolute -top-12 -left-12 w-48 h-48 bg-primary/5 rounded-full blur-3xl"></div>
                            
                            <div class="relative z-10">
                                <div class="mb-10">
                                    <h3 class="text-2xl font-bold text-dark mb-2">أرسل رسالة سريعة</h3>
                                    <p class="text-gray-500">سنكون سعداء بالرد على استفساراتك في غضون 24 ساعة.</p>
                                </div>

                                <div v-if="$page.props.flash && $page.props.flash.success" class="mb-8 p-5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-fade-in">
                                    <div class="w-10 h-10 rounded-full bg-emerald-500/10 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </div>
                                    <p class="font-medium">{{ $page.props.flash.success }}</p>
                                </div>

                                <form @submit.prevent="submit" class="space-y-8">
                                    <div class="grid md:grid-cols-2 gap-8">
                                        <div class="space-y-2">
                                            <label for="name" class="block text-sm font-bold text-gray-700 mr-2">الاسم بالكامل</label>
                                            <input 
                                                id="name" v-model="form.name" type="text" 
                                                class="w-full px-6 py-4 rounded-2xl border-none bg-gray-50 focus:bg-white ring-1 ring-gray-200 focus:ring-2 focus:ring-primary outline-none transition-all duration-300"
                                                :class="{ 'ring-red-400': form.errors.name }" placeholder="محمد أحمد"
                                            />
                                            <p v-if="form.errors.name" class="text-red-500 text-xs mt-1 mr-2 font-medium">{{ form.errors.name }}</p>
                                        </div>
                                        <div class="space-y-2">
                                            <label for="email" class="block text-sm font-bold text-gray-700 mr-2">البريد الإلكتروني</label>
                                            <input 
                                                id="email" v-model="form.email" type="email" 
                                                class="w-full px-6 py-4 rounded-2xl border-none bg-gray-50 focus:bg-white ring-1 ring-gray-200 focus:ring-2 focus:ring-primary outline-none transition-all duration-300"
                                                :class="{ 'ring-red-400': form.errors.email }" placeholder="name@example.com"
                                            />
                                            <p v-if="form.errors.email" class="text-red-500 text-xs mt-1 mr-2 font-medium">{{ form.errors.email }}</p>
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <label for="subject" class="block text-sm font-bold text-gray-700 mr-2">موضوع الرسالة</label>
                                        <input 
                                            id="subject" v-model="form.subject" type="text" 
                                            class="w-full px-6 py-4 rounded-2xl border-none bg-gray-50 focus:bg-white ring-1 ring-gray-200 focus:ring-2 focus:ring-primary outline-none transition-all duration-300"
                                            :class="{ 'ring-red-400': form.errors.subject }" placeholder="كيف يمكننا مساعدتك؟"
                                        />
                                        <p v-if="form.errors.subject" class="text-red-500 text-xs mt-1 mr-2 font-medium">{{ form.errors.subject }}</p>
                                    </div>

                                    <div class="space-y-2">
                                        <label for="message" class="block text-sm font-bold text-gray-700 mr-2">تفاصيل الرسالة</label>
                                        <textarea 
                                            id="message" v-model="form.message" rows="5" 
                                            class="w-full px-6 py-4 rounded-3xl border-none bg-gray-50 focus:bg-white ring-1 ring-gray-200 focus:ring-2 focus:ring-primary outline-none transition-all duration-300 resize-none"
                                            :class="{ 'ring-red-400': form.errors.message }" placeholder="اكتب رسالتك هنا بالتفصيل..."
                                        ></textarea>
                                        <p v-if="form.errors.message" class="text-red-500 text-xs mt-1 mr-2 font-medium">{{ form.errors.message }}</p>
                                    </div>

                                    <button 
                                        type="submit" 
                                        class="group relative w-full h-16 bg-dark text-white font-bold rounded-2xl overflow-hidden shadow-xl hover:shadow-primary/20 transition-all duration-300 disabled:opacity-70"
                                        :disabled="form.processing"
                                    >
                                        <div class="absolute inset-0 bg-gradient-to-l from-primary to-secondary opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        <div class="relative flex items-center justify-center gap-3">
                                            <span v-if="form.processing" class="flex items-center gap-2">
                                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                                جاري الإرسال...
                                            </span>
                                            <template v-else>
                                                <span>إرسال الطلب الآن</span>
                                                <svg class="w-5 h-5 group-hover:translate-x-[-4px] transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                                </svg>
                                            </template>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
.animate-fade-in {
    animation: fadeIn 0.5s ease-out forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
