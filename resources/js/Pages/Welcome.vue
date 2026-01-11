<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';
import Navbar from '@/Components/Navbar.vue';
import HeroSection from '@/Components/HeroSection.vue';
import ServiceCard from '@/Components/ServiceCard.vue';
import PortfolioPreview from '@/Components/PortfolioPreview.vue';
import Testimonials from '@/Components/Testimonials.vue';
import Footer from '@/Components/Footer.vue';
import StatsSection from '@/Components/StatsSection.vue';
import PricingSection from '@/Components/PricingSection.vue';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const page = usePage();
const trans = computed(() => page.props.translations || {});

const services = computed(() => [
    {
        title: trans.value['Branding Title'],
        description: trans.value['Branding Desc'],
        icon: 'branding',
        route: '/services/branding',
        highlight: 'هوية مميزة'
    },
    {
        title: trans.value['Development Title'],
        description: trans.value['Development Desc'],
        icon: 'dev',
        route: '/services/development',
        highlight: 'حلول تقنية'
    },
    {
        title: trans.value['Social Title'],
        description: trans.value['Social Desc'],
        icon: 'social',
        route: '/services/social-media',
        highlight: 'نمو رقمي'
    },
]);

const sectionRefs = ref({});

onMounted(() => {
    // Intersection Observer for scroll animations
    setTimeout(() => {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe section headers
        document.querySelectorAll('.section-header').forEach((el) => {
            observer.observe(el);
        });

        // Observe feature cards
        document.querySelectorAll('.feature-card').forEach((el) => {
            observer.observe(el);
        });
    }, 300);
});
</script>

<template>
    <Head :title="trans['Home']" />

    <div class="bg-gray-50 dark:bg-gray-900 text-dark font-sans selection:bg-primary selection:text-white" :dir="$page.props.locale === 'ar' ? 'rtl' : 'ltr'">
        <Navbar />

        <main>
            <!-- Hero Section -->
            <HeroSection />

            <!-- Services Section -->
            <section 
                ref="el => sectionRefs.services = el"
                class="py-24 lg:py-32 bg-gradient-to-b from-white via-gray-50/50 to-white dark:from-gray-900 dark:via-gray-800/50 dark:to-gray-900 relative overflow-hidden"
                id="services"
            >
                <!-- Background Decorations -->
                <div class="absolute top-0 right-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl -ml-48 -mb-48"></div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <!-- Section Header -->
                    <div class="text-center mb-20 opacity-0 translate-y-8 transition-all duration-1000 section-header">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary text-sm font-bold tracking-wider uppercase mb-6">
                            <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                            {{ trans['Our Services'] || 'خدماتنا' }}
                        </div>
                        <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading text-dark dark:text-white mb-6 leading-tight">
                            {{ trans['Integrated Digital Solutions'] || 'حلول رقمية متكاملة' }}
                        </h2>
                        <div class="w-24 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary mx-auto rounded-full mb-6"></div>
                        <p class="text-lg lg:text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto leading-relaxed">
                            {{ trans['Solutions Desc'] || 'نقدم مجموعة شاملة من الخدمات الرقمية التي تساعدك على النمو والتطور في العصر الرقمي' }}
                        </p>
                    </div>

                    <!-- Services Grid -->
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                        <ServiceCard 
                            v-for="(service, index) in services" 
                            :key="index"
                            :title="service.title" 
                            :description="service.description"
                            :route="service.route"
                            :highlight="service.highlight"
                            :style="{ transitionDelay: `${index * 150}ms` }"
                        >
                            <template #icon>
                                <!-- Custom Icons with Enhanced Design -->
                                <svg v-if="service.icon === 'branding'" class="w-8 h-8 lg:w-10 lg:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                </svg>
                                <svg v-else-if="service.icon === 'dev'" class="w-8 h-8 lg:w-10 lg:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                <svg v-else class="w-8 h-8 lg:w-10 lg:h-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                                </svg>
                            </template>
                        </ServiceCard>
                    </div>
                </div>
            </section>

            <!-- Portfolio Section -->
            <PortfolioPreview />

            <!-- Stats Section -->
            <StatsSection />

            <!-- Pricing Section -->
            <PricingSection />

            <!-- Why Choose Us Section -->
            <section 
                ref="el => sectionRefs.whyChooseUs = el"
                class="py-12 lg:py-16 bg-gradient-to-br from-primary via-primary-dark to-secondary text-white relative overflow-hidden"
            >
                <!-- Animated Background -->
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10"></div>
                <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-white/5 rounded-full blur-3xl -mr-48 -mt-48 animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary/30 rounded-full blur-3xl -ml-48 -mb-48 animate-pulse" style="animation-delay: 1.5s;"></div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <!-- Section Header -->
                    <div class="text-center mb-12 opacity-0 translate-y-8 transition-all duration-1000 section-header">
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-white text-sm font-bold tracking-wider uppercase mb-4">
                            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                            {{ trans['Why Choose Us'] || 'لماذا تختار رائج؟' }}
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold font-heading mb-4 leading-tight bg-gradient-to-r from-white via-yellow-100 to-white bg-clip-text text-transparent">
                            {{ trans['Why Choose Us'] || 'لماذا تختار رائج؟' }}
                        </h2>
                        <div class="w-24 h-1.5 bg-gradient-to-r from-transparent via-white/40 to-transparent mx-auto rounded-full mb-4"></div>
                        <p class="text-lg lg:text-xl text-blue-50 max-w-3xl mx-auto leading-relaxed">
                            {{ trans['Why Choose Us Desc'] || 'نحن نقدم قيمة حقيقية تجمع بين الإبداع والجودة والسرعة. فريق من المحترفين متحمسين لنجاح مشروعك' }}
                        </p>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-6">
                        <div 
                            v-for="(feature, index) in [
                                { icon: 'bolt', title: trans['Speed Execution'] || 'تنفيذ سريع', desc: trans['Speed Desc'] || 'ننفذ مشاريعك بسرعة دون التضحية بالجودة. تسليم في الوقت المحدد دائماً', gradient: 'from-yellow-400 to-orange-500' },
                                { icon: 'gem', title: trans['Exceptional Quality'] || 'جودة استثنائية', desc: trans['Quality Desc'] || 'نلتزم بأعلى معايير الجودة في كل مشروع. دقة في التفاصيل وتميز في المخرجات', gradient: 'from-blue-400 to-purple-500' },
                                { icon: 'handshake', title: trans['Continuous Support'] || 'دعم مستمر', desc: trans['Support Desc'] || 'نقدم دعم فني مستمر بعد تسليم المشروع. فريقك دائماً معك', gradient: 'from-green-400 to-teal-500' },
                                { icon: 'tag', title: trans['Competitive Prices'] || 'أسعار تنافسية', desc: trans['Prices Desc'] || 'عروض وأسعار تنافسية تناسب جميع الميزانيات. قيمة ممتازة مقابل السعر', gradient: 'from-pink-400 to-red-500' }
                            ]"
                            :key="index"
                            class="group relative p-6 lg:p-8 bg-white/10 backdrop-blur-2xl rounded-2xl border-2 border-white/20 hover:bg-white/20 hover:border-white/40 transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl hover:shadow-white/10 opacity-0 translate-y-8 feature-card overflow-hidden"
                            :style="{ transitionDelay: `${index * 150}ms` }"
                        >
                            <!-- Animated Gradient Background -->
                            <div 
                                class="absolute inset-0 bg-gradient-to-br opacity-0 group-hover:opacity-20 transition-opacity duration-500"
                                :class="`${feature.gradient}`"
                            ></div>

                            <!-- Icon -->
                            <div class="relative mb-5">
                                <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-xl bg-white/10 backdrop-blur-sm transform group-hover:scale-110 group-hover:rotate-12 transition-all duration-500">
                                    <!-- Bolt Icon -->
                                    <svg v-if="feature.icon === 'bolt'" class="w-8 h-8 text-yellow-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <!-- Gem/Diamond Icon -->
                                    <svg v-else-if="feature.icon === 'gem'" class="w-8 h-8 text-blue-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                                    </svg>
                                    <!-- Handshake Icon -->
                                    <svg v-else-if="feature.icon === 'handshake'" class="w-8 h-8 text-green-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <!-- Tag/Discount Icon -->
                                    <svg v-else-if="feature.icon === 'tag'" class="w-8 h-8 text-pink-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <div class="absolute inset-0 blur-xl opacity-0 group-hover:opacity-50 transition-opacity duration-500" :class="`bg-gradient-to-br ${feature.gradient}`"></div>
                            </div>
                            
                            <!-- Content -->
                            <h3 class="relative text-lg lg:text-xl font-bold font-heading mb-3 group-hover:text-yellow-200 transition-colors duration-300">
                                {{ feature.title }}
                            </h3>
                            <p class="relative text-blue-100 text-sm leading-relaxed group-hover:text-white transition-colors duration-300">
                                {{ feature.desc }}
                            </p>

                            <!-- Decorative Elements -->
                            <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 rounded-bl-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="absolute bottom-0 left-0 w-20 h-20 bg-white/5 rounded-tr-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                            <!-- Shine Effect -->
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Testimonials -->
            <Testimonials />

            <!-- CTA Section -->
            <section 
                ref="el => sectionRefs.cta = el"
                class="py-10 lg:py-12 relative overflow-hidden bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900"
            >
                <!-- Animated Background -->
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10 mix-blend-soft-light"></div>
                <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[150px] animate-pulse"></div>
                <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-secondary/20 rounded-full blur-[120px] animate-pulse" style="animation-delay: 1.5s;"></div>

                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                    <div class="opacity-0 translate-y-8 transition-all duration-1000 section-header">
                        <!-- Badge -->
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/20 text-primary text-sm font-bold tracking-wider uppercase mb-8 backdrop-blur-sm border border-primary/30">
                            <span class="w-2 h-2 rounded-full bg-primary animate-ping"></span>
                            ابدأ رحلتك الرقمية
                        </div>

                        <!-- Heading -->
                        <h2 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-bold font-heading text-white mb-8 leading-tight">
                            {{ trans['Ready To Grow'] || 'جاهز للنمو؟' }}
                        </h2>
                        
                        <!-- Subtitle -->
                        <p class="text-xl lg:text-2xl text-gray-300 mb-12 leading-relaxed max-w-3xl mx-auto">
                            {{ trans['Ready Desc'] || 'دعنا نعمل معاً لتحويل رؤيتك إلى واقع رقمي مذهل. فريقنا جاهز لمساعدتك في كل خطوة.' }}
                        </p>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                            <Link 
                                href="/register" 
                                class="group relative px-10 py-5 bg-gradient-to-r from-primary via-primary-dark to-primary text-white rounded-2xl font-bold text-lg lg:text-xl overflow-hidden shadow-2xl shadow-primary/30 hover:shadow-primary/50 transition-all duration-300 hover:-translate-y-2 hover:scale-105"
                            >
                                <!-- Animated Background -->
                                <div class="absolute inset-0 bg-gradient-to-r from-primary-dark via-primary to-primary-dark bg-[length:200%_100%] group-hover:bg-[position:100%_0] transition-all duration-500"></div>
                                
                                <!-- Shine Effect -->
                                <div class="absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 bg-gradient-to-r from-transparent via-white/20 to-transparent"></div>
                                
                                <span class="relative flex items-center gap-3">
                                    {{ trans['Join Us Now'] || 'انضم إلينا الآن' }}
                                    <svg class="w-6 h-6 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </span>
                            </Link>
                            
                            <Link 
                                href="/contact" 
                                class="group relative px-10 py-5 bg-transparent border-2 border-white/30 text-white rounded-2xl font-bold text-lg lg:text-xl hover:bg-white hover:text-gray-900 hover:border-white transition-all duration-300 hover:-translate-y-2 hover:scale-105 backdrop-blur-sm"
                            >
                                <span class="relative flex items-center gap-3">
                                    {{ trans['Contact Us'] || 'تواصل معنا' }}
                                    <svg class="w-6 h-6 transform group-hover:rotate-12 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </span>
                            </Link>
                        </div>

                        <!-- Trust Indicators -->
                        <div class="mt-16 flex flex-wrap items-center justify-center gap-8 text-gray-400 text-sm">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>ضمان الجودة 100%</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span>+500 عميل سعيد</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span>دعم فني 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <Footer />
    </div>
</template>

<style scoped>
/* Scroll Animation Classes */
.section-header.animate-in {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

.feature-card.animate-in {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

/* Smooth Transitions */
section {
    scroll-margin-top: 100px;
}
</style>
