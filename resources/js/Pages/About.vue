<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';
import Navbar from '@/Components/Navbar.vue';
import Footer from '@/Components/Footer.vue';
import PageHeader from '@/Components/PageHeader.vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const isVisible = ref(false);

onMounted(() => {
    setTimeout(() => {
        isVisible.value = true;
    }, 100);
});

const values = computed(() => [
    {
        icon: '🎯',
        title: trans.value['Our Mission'] || 'مهمتنا',
        description: trans.value['Mission Desc'] || 'نسعى لتحويل الأفكار إلى حلول رقمية مبتكرة تلبي احتياجات عملائنا وتتجاوز توقعاتهم.',
    },
    {
        icon: '👁️',
        title: trans.value['Our Vision'] || 'رؤيتنا',
        description: trans.value['Vision Desc'] || 'أن نكون الشريك الرقمي الموثوق الذي يساعد الشركات في النمو والتطور في العصر الرقمي.',
    },
    {
        icon: '💎',
        title: trans.value['Our Values'] || 'قيمنا',
        description: trans.value['Values Desc'] || 'نؤمن بالإبداع والجودة والشفافية والتزامنا بتقديم أفضل الخدمات لعملائنا.',
    },
]);

const team = computed(() => [
    {
        name: 'فريق التطوير',
        role: 'مطورو الويب',
        description: 'متخصصون في إنشاء تطبيقات ويب عالية الأداء',
        gradient: 'from-blue-500 to-cyan-500',
    },
    {
        name: 'فريق التصميم',
        role: 'مصممو UI/UX',
        description: 'إبداع لا حدود له في تصميم واجهات المستخدم',
        gradient: 'from-purple-500 to-pink-500',
    },
    {
        name: 'فريق التسويق',
        role: 'متخصصو التسويق الرقمي',
        description: 'استراتيجيات تسويقية تزيد من وصولك لعملائك',
        gradient: 'from-orange-500 to-red-500',
    },
    {
        name: 'فريق الدعم',
        role: 'خدمة العملاء',
        description: 'دعم فني مستمر لضمان نجاح مشاريعك',
        gradient: 'from-green-500 to-emerald-500',
    },
]);
</script>

<template>
    <Head :title="trans['About Us'] || 'من نحن'" />

    <div class="bg-gray-50 dark:bg-gray-900 text-dark font-sans selection:bg-primary/30 selection:text-primary-dark" :dir="$page.props.locale === 'ar' ? 'rtl' : 'ltr'">
        <Navbar />

        <PageHeader 
            :title="trans['About Us'] || 'من نحن'" 
            subtitle="نحن فريق من المحترفين متحمسين لتحويل رؤيتك إلى واقع رقمي مذهل"
            backgroundImage="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1920"
            :breadcrumbs="[
                { label: trans['Home'] || 'الرئيسية', url: '/' },
                { label: trans['About Us'] || 'من نحن' }
            ]"
        />

        <main class="relative overflow-hidden">
            <!-- Introduction Section -->
            <section class="py-24 relative">
                <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-secondary/5"></div>
                
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="grid lg:grid-cols-2 gap-16 items-center">
                        <div 
                            class="transform transition-all duration-1000 ease-out"
                            :class="isVisible ? 'translate-x-0 opacity-100' : '-translate-x-12 opacity-0'"
                        >
                            <div class="relative">
                                <div class="absolute -inset-4 bg-gradient-to-r from-primary/20 to-secondary/20 rounded-3xl blur-2xl opacity-50"></div>
                                <div class="relative bg-white dark:bg-gray-800 rounded-3xl p-8 shadow-2xl border border-gray-100 dark:border-gray-700">
                                    <h2 class="text-4xl md:text-5xl font-bold font-heading mb-6 bg-gradient-to-r from-primary via-secondary to-primary bg-clip-text text-transparent">
                                        {{ trans['Who We Are'] || 'من نحن' }}
                                    </h2>
                                    <div class="space-y-4 text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                                        <p>
                                            {{ trans['About Desc 1'] || 'نحن شركة رائدة في مجال الحلول الرقمية، متخصصون في تقديم خدمات تطوير الويب، التصميم، والتسويق الرقمي.' }}
                                        </p>
                                        <p>
                                            {{ trans['About Desc 2'] || 'بفريق من الخبراء والمبدعين، نعمل على تحويل أفكار عملائنا إلى مشاريع رقمية ناجحة ومؤثرة.' }}
                                        </p>
                                        <p>
                                            {{ trans['About Desc 3'] || 'نؤمن بقوة الابتكار والتكنولوجيا في بناء المستقبل الرقمي، ونلتزم بتقديم أفضل الحلول لعملائنا.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div 
                            class="grid grid-cols-2 gap-6 transform transition-all duration-1000 delay-300 ease-out"
                            :class="isVisible ? 'translate-x-0 opacity-100' : 'translate-x-12 opacity-0'"
                        >
                            <div class="space-y-6">
                                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 dark:border-gray-700">
                                    <div class="text-5xl mb-4">🚀</div>
                                    <h3 class="text-xl font-bold mb-2 text-dark dark:text-white">{{ trans['Innovation'] || 'الابتكار' }}</h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm">نستخدم أحدث التقنيات والأدوات</p>
                                </div>
                                <div class="bg-gradient-to-br from-primary to-primary-dark rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-white">
                                    <div class="text-5xl mb-4">💼</div>
                                    <h3 class="text-xl font-bold mb-2">{{ trans['Experience'] || 'الخبرة' }}</h3>
                                    <p class="text-blue-100 text-sm">+500 مشروع ناجح</p>
                                </div>
                            </div>
                            <div class="space-y-6 pt-12">
                                <div class="bg-gradient-to-br from-secondary to-orange-600 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 text-white">
                                    <div class="text-5xl mb-4">⭐</div>
                                    <h3 class="text-xl font-bold mb-2">{{ trans['Quality'] || 'الجودة' }}</h3>
                                    <p class="text-orange-100 text-sm">معايير عالية في كل مشروع</p>
                                </div>
                                <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100 dark:border-gray-700">
                                    <div class="text-5xl mb-4">🤝</div>
                                    <h3 class="text-xl font-bold mb-2 text-dark dark:text-white">{{ trans['Partnership'] || 'الشراكة' }}</h3>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm">نعمل كفريق واحد مع عملائنا</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Mission, Vision, Values Section -->
            <section class="py-24 bg-white dark:bg-gray-800 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-full">
                    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-primary/5 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-secondary/5 rounded-full blur-3xl"></div>
                </div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold font-heading mb-4 text-dark dark:text-white">
                            {{ trans['Our Foundation'] || 'أسسنا' }}
                        </h2>
                        <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full"></div>
                    </div>

                    <div class="grid md:grid-cols-3 gap-8">
                        <div 
                            v-for="(value, index) in values" 
                            :key="index"
                            class="group relative bg-white dark:bg-gray-900 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-4 border border-gray-100 dark:border-gray-700"
                            :style="{ transitionDelay: `${index * 150}ms` }"
                        >
                            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-secondary/5 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                            <div class="relative">
                                <div class="text-6xl mb-6 transform group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500">
                                    {{ value.icon }}
                                </div>
                                <h3 class="text-2xl font-bold mb-4 text-dark dark:text-white">{{ value.title }}</h3>
                                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">{{ value.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Team Section -->
            <section class="py-24 relative">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold font-heading mb-4 text-dark dark:text-white">
                            {{ trans['Our Teams'] || 'فرقنا المتخصصة' }}
                        </h2>
                        <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            {{ trans['Teams Desc'] || 'فريق متعدد التخصصات يعمل بانسجام لتحقيق أهدافك' }}
                        </p>
                        <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto rounded-full mt-4"></div>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <div 
                            v-for="(member, index) in team" 
                            :key="index"
                            class="group relative overflow-hidden rounded-3xl bg-white dark:bg-gray-800 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-4"
                        >
                            <div :class="`absolute inset-0 bg-gradient-to-br ${member.gradient} opacity-0 group-hover:opacity-100 transition-opacity duration-500`"></div>
                            <div class="relative p-8 h-full flex flex-col">
                                <div class="mb-6">
                                    <div :class="`w-20 h-20 rounded-2xl bg-gradient-to-br ${member.gradient} flex items-center justify-center text-white text-3xl mb-4 transform group-hover:scale-110 group-hover:rotate-6 transition-transform duration-500`">
                                        👥
                                    </div>
                                </div>
                                <h3 class="text-xl font-bold mb-2 text-dark dark:text-white group-hover:text-white transition-colors duration-500">
                                    {{ member.name }}
                                </h3>
                                <p class="text-secondary font-semibold mb-3 group-hover:text-white transition-colors duration-500">
                                    {{ member.role }}
                                </p>
                                <p class="text-gray-600 dark:text-gray-400 text-sm flex-grow group-hover:text-white/90 transition-colors duration-500">
                                    {{ member.description }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Stats Section -->
            <section class="py-24 bg-gradient-to-br from-primary via-primary-dark to-primary text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10"></div>
                <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-secondary/20 rounded-full blur-3xl"></div>

                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl md:text-5xl font-bold font-heading mb-4">
                            {{ trans['Our Achievements'] || 'إنجازاتنا بالأرقام' }}
                        </h2>
                        <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                            {{ trans['Achievements Desc'] || 'أرقام تعكس جودة عملنا وثقة عملائنا' }}
                        </p>
                    </div>

                    <div class="grid md:grid-cols-4 gap-8">
                        <div class="text-center group">
                            <div class="text-6xl font-bold font-heading mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                +500
                            </div>
                            <div class="text-blue-100 text-lg font-semibold uppercase tracking-wider">
                                {{ trans['Projects Completed'] || 'مشروع مكتمل' }}
                            </div>
                        </div>
                        <div class="text-center group">
                            <div class="text-6xl font-bold font-heading mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                98%
                            </div>
                            <div class="text-blue-100 text-lg font-semibold uppercase tracking-wider">
                                {{ trans['Client Satisfaction'] || 'رضا العملاء' }}
                            </div>
                        </div>
                        <div class="text-center group">
                            <div class="text-6xl font-bold font-heading mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                +50
                            </div>
                            <div class="text-blue-100 text-lg font-semibold uppercase tracking-wider">
                                {{ trans['Team Members'] || 'عضو في الفريق' }}
                            </div>
                        </div>
                        <div class="text-center group">
                            <div class="text-6xl font-bold font-heading mb-4 transform group-hover:scale-110 transition-transform duration-300">
                                10+
                            </div>
                            <div class="text-blue-100 text-lg font-semibold uppercase tracking-wider">
                                {{ trans['Years Experience'] || 'سنوات خبرة' }}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-24 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900"></div>
                <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10"></div>

                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
                    <h2 class="text-4xl md:text-5xl font-bold font-heading text-white mb-6 leading-tight">
                        {{ trans['Ready To Work Together'] || 'جاهزون للعمل معاً؟' }}
                    </h2>
                    <p class="text-xl text-gray-400 mb-10 leading-relaxed">
                        {{ trans['Work Together Desc'] || 'دعنا نناقش مشروعك القادم ونحوله إلى واقع رقمي مذهل' }}
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center gap-6">
                        <Link 
                            href="/contact" 
                            class="group relative px-8 py-4 bg-primary text-white rounded-2xl font-bold text-lg hover:bg-primary-dark transition-all shadow-lg shadow-primary/30 hover:shadow-xl hover:shadow-primary/40 transform hover:-translate-y-1 overflow-hidden"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary-dark to-primary bg-[length:200%_100%] group-hover:bg-[position:100%_0] transition-all duration-500"></div>
                            <span class="relative flex items-center justify-center gap-2">
                                {{ trans['Contact Us'] || 'اتصل بنا' }}
                                <svg class="w-5 h-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </Link>
                        <Link 
                            href="/portfolio" 
                            class="px-8 py-4 bg-transparent border-2 border-gray-600 text-white rounded-2xl font-bold text-lg hover:bg-white hover:text-dark transition-all transform hover:-translate-y-1"
                        >
                            {{ trans['View Our Work'] || 'شاهد أعمالنا' }}
                        </Link>
                    </div>
                </div>
            </section>
        </main>

        <Footer />
    </div>
</template>

