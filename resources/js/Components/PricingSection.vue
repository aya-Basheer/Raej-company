<script setup>
import { ref, onMounted } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const isVisible = ref(false);
const sectionRef = ref(null);

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        isVisible.value = true;
                    }, 100);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1 }
    );

    if (sectionRef.value) {
        observer.observe(sectionRef.value);
    }
});

const packages = computed(() => [
    {
        id: 1,
        name: 'الباقة الأساسية',
        subtitle: 'مثالية للشركات الناشئة',
        price: '2,499',
        period: 'شهرياً',
        icon: 'rocket',
        color: 'primary',
        popular: false,
        features: [
            'تصميم هوية بصرية أساسية',
            'موقع ويب احترافي (5 صفحات)',
            'إدارة محتوى السوشيال ميديا (3 منصات)',
            '10 منشورات شهرياً',
            'دعم فني عبر البريد الإلكتروني',
            'تسليم المشروع خلال 4 أسابيع'
        ],
        buttonText: 'ابدأ الآن',
        buttonLink: '/contact'
    },
    {
        id: 2,
        name: 'الباقة المتقدمة',
        subtitle: 'الأفضل للشركات المتوسطة',
        price: '4,999',
        period: 'شهرياً',
        icon: 'star',
        color: 'secondary',
        popular: true,
        badge: 'الأكثر اختياراً',
        features: [
            'تصميم هوية بصرية متكاملة',
            'موقع ويب تفاعلي (10 صفحات)',
            'إدارة محتوى السوشيال ميديا (5 منصات)',
            '20 منشور شهرياً',
            'إنتاج فيديوهات احترافية (2 فيديو/شهر)',
            'دعم فني هاتفي 24/7',
            'تسليم المشروع خلال 3 أسابيع',
            'تحديثات مجانية لمدة 3 أشهر'
        ],
        buttonText: 'اختر الباقة',
        buttonLink: '/contact'
    },
    {
        id: 3,
        name: 'الباقة المميزة',
        subtitle: 'للشركات الكبيرة والمؤسسات',
        price: '9,999',
        period: 'شهرياً',
        icon: 'crown',
        color: 'primary',
        popular: false,
        features: [
            'تصميم هوية بصرية شاملة + دليل استخدام',
            'موقع ويب متقدم + تطبيق موبايل',
            'إدارة محتوى السوشيال ميديا (جميع المنصات)',
            '40 منشور شهرياً',
            'إنتاج فيديوهات احترافية (5 فيديو/شهر)',
            'حملات إعلانية مدفوعة',
            'مدير حساب مخصص',
            'دعم فني متميز 24/7',
            'تسليم المشروع خلال أسبوعين',
            'تحديثات وتطوير مستمر لمدة 6 أشهر',
            'تقارير أداء شهرية مفصلة'
        ],
        buttonText: 'تواصل معنا',
        buttonLink: '/contact'
    }
]);
</script>

<template>
    <section 
        ref="sectionRef"
        class="py-24 lg:py-32 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden"
    >
        <!-- Background Decorations -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl -ml-48 -mb-48"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/3 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div 
                class="text-center mb-16 transition-all duration-1000"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary/10 text-secondary text-sm font-bold tracking-wider uppercase mb-6">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    باقاتنا المميزة
                </div>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading text-dark dark:text-white mb-6 leading-tight">
                    اختر الباقة المناسبة لمشروعك
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary mx-auto rounded-full mb-6"></div>
                <p class="text-lg lg:text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto leading-relaxed">
                    باقات شاملة تجمع بين تصميم الهويات، بناء المواقع، وإدارة المحتوى بتكلفة تنافسية
                </p>
            </div>

            <!-- Pricing Cards -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                <div
                    v-for="(pkg, index) in packages"
                    :key="pkg.id"
                    class="group relative bg-white dark:bg-gray-800 rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border-2 overflow-hidden"
                    :class="[
                        pkg.popular 
                            ? 'border-secondary lg:scale-105 lg:-translate-y-4' 
                            : 'border-gray-100 dark:border-gray-700/50',
                        isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'
                    ]"
                    :style="{ transitionDelay: `${index * 150}ms` }"
                >
                    <!-- Popular Badge -->
                    <div 
                        v-if="pkg.popular"
                        class="absolute top-0 right-0 bg-gradient-to-r from-secondary to-orange-600 text-white px-6 py-2 rounded-bl-2xl rounded-tr-3xl text-sm font-bold shadow-lg flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        {{ pkg.badge }}
                    </div>

                    <!-- Gradient Background on Hover -->
                    <div 
                        class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                        :class="pkg.color === 'primary' ? 'bg-gradient-to-br from-primary/5 to-primary/2' : 'bg-gradient-to-br from-secondary/5 to-secondary/2'"
                    ></div>

                    <div class="relative z-10">
                        <!-- Icon -->
                        <div class="w-20 h-20 lg:w-24 lg:h-24 mx-auto mb-6 flex items-center justify-center rounded-2xl transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-500"
                             :class="pkg.color === 'primary' ? 'bg-primary/10 text-primary' : 'bg-secondary/10 text-secondary'">
                            <!-- Rocket Icon -->
                            <svg v-if="pkg.icon === 'rocket'" class="w-12 h-12 lg:w-14 lg:h-14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <!-- Star Icon -->
                            <svg v-else-if="pkg.icon === 'star'" class="w-12 h-12 lg:w-14 lg:h-14" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <!-- Crown Icon -->
                            <svg v-else-if="pkg.icon === 'crown'" class="w-12 h-12 lg:w-14 lg:h-14" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M5 16L3 5l5.5.5L12 4l3.5 1.5L21 5l-2 11H5zm1.2-2h11.6l1.1-7.2-3.3.3L12 6.5 9.4 6.8 6.1 6.5l1.1 7.5z"/>
                                <path d="M4 16h16v2H4v-2zm1 2h14v1H5v-1z"/>
                            </svg>
                        </div>

                        <!-- Package Name -->
                        <h3 class="text-2xl lg:text-3xl font-bold font-heading text-dark dark:text-white mb-2">
                            {{ pkg.name }}
                        </h3>
                        <p class="text-gray-500 dark:text-gray-400 mb-8">
                            {{ pkg.subtitle }}
                        </p>

                        <!-- Price -->
                        <div class="mb-8 pb-8 border-b border-gray-100 dark:border-gray-700/50">
                            <div class="flex items-baseline gap-2">
                                <span 
                                    class="text-5xl lg:text-6xl font-bold font-heading"
                                    :class="pkg.color === 'primary' ? 'text-primary' : 'text-secondary'"
                                >
                                    {{ pkg.price }}
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">ريال</span>
                            </div>
                            <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">
                                {{ pkg.period }}
                            </p>
                        </div>

                        <!-- Features List -->
                        <ul class="space-y-4 mb-10">
                            <li 
                                v-for="(feature, fIndex) in pkg.features" 
                                :key="fIndex"
                                class="flex items-start gap-3 group/item"
                            >
                                <div 
                                    class="w-6 h-6 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 transition-all duration-300"
                                    :class="pkg.color === 'primary' ? 'bg-primary/10 text-primary group-hover/item:bg-primary group-hover/item:text-white' : 'bg-secondary/10 text-secondary group-hover/item:bg-secondary group-hover/item:text-white'"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="text-gray-600 dark:text-gray-300 flex-1 leading-relaxed">
                                    {{ feature }}
                                </span>
                            </li>
                        </ul>

                        <!-- CTA Button -->
                        <Link
                            :href="pkg.buttonLink"
                            class="group/btn relative w-full py-4 px-6 rounded-2xl font-bold text-lg text-center overflow-hidden transition-all duration-300 transform hover:scale-105"
                            :class="pkg.popular 
                                ? 'bg-gradient-to-r from-secondary to-orange-600 text-white shadow-xl shadow-secondary/30 hover:shadow-2xl hover:shadow-secondary/40' 
                                : pkg.color === 'primary'
                                    ? 'bg-primary text-white shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30'
                                    : 'bg-secondary text-white shadow-lg shadow-secondary/20 hover:shadow-xl hover:shadow-secondary/30'"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                            <span class="relative flex items-center justify-center gap-2">
                                {{ pkg.buttonText }}
                                <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </Link>
                    </div>

                    <!-- Decorative Elements -->
                    <div 
                        class="absolute bottom-0 right-0 w-32 h-32 rounded-tl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"
                        :class="pkg.color === 'primary' ? 'bg-primary/10' : 'bg-secondary/10'"
                    ></div>
                </div>
            </div>

            <!-- Note -->
            <div 
                class="mt-16 text-center transition-all duration-1000 delay-500"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    جميع الباقات قابلة للتخصيص حسب احتياجاتك
                </p>
                <Link 
                    href="/contact" 
                    class="inline-flex items-center gap-2 text-primary font-semibold hover:gap-4 transition-all duration-300"
                >
                    احجز استشارة مجانية
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </Link>
            </div>
        </div>
    </section>
</template>

