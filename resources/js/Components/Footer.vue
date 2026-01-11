<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

const page = usePage();
const trans = computed(() => page.props.translations || {});

const currentYear = new Date().getFullYear();
</script>

<template>
    <div class="mt-12">
        <!-- Modern Angled Slant Divider -->
        <div class="w-full overflow-hidden leading-[0]">
            <svg class="relative block w-full h-[60px] md:h-[100px] text-black dark:text-gray-900" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path fill="currentColor" d="M0,0 C200,0 400,100 600,60 C800,20 1000,0 1200,0 V120 H0 Z"></path>
            </svg>
        </div>

        <footer class="bg-black text-white relative overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-10"></div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-16 mb-16 pt-12 pb-8">
                    <!-- Brand Info -->
                    <div class="lg:col-span-1">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="relative">
                                <div class="absolute inset-0 bg-primary/20 rounded-full blur-lg"></div>
                                <ApplicationLogo class="relative h-12 w-auto fill-current text-white" />
                            </div>
                            <span class="text-3xl font-bold font-heading bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">رائج</span>
                        </div>
                        <p class="text-gray-400 leading-relaxed mb-6 text-sm lg:text-base">
                            {{ trans['Footer Tagline'] || 'شريكك الموثوق في رحلة التحول الرقمي. نحول أفكارك إلى واقع رقمي مذهل.' }}
                        </p>
                        
                        <!-- Social Media Icons -->
                        <div class="flex gap-3">
                            <!-- Twitter -->
                            <a 
                                href="#" 
                                class="group relative w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-blue-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-500/30"
                                title="Twitter"
                            >
                                <svg class="w-5 h-5 transform group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"></path>
                                </svg>
                            </a>
                             <!-- Instagram -->
                             <a 
                                 href="#" 
                                 class="group relative w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-gradient-to-r hover:from-purple-500 hover:to-pink-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-pink-500/30"
                                 title="Instagram"
                             >
                                 <svg class="w-5 h-5 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-width="1.5"></rect>
                                     <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" stroke-width="1.5"></path>
                                     <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-width="1.5" stroke-linecap="round"></line>
                                 </svg>
                             </a>
                            <!-- LinkedIn -->
                            <a 
                                href="#" 
                                class="group relative w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-blue-600 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-blue-600/30"
                                title="LinkedIn"
                            >
                                <svg class="w-5 h-5 transform group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                            <!-- WhatsApp -->
                            <a 
                                href="#" 
                                class="group relative w-11 h-11 rounded-xl bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-green-500 transition-all duration-300 hover:scale-110 hover:shadow-lg hover:shadow-green-500/30"
                                title="WhatsApp"
                            >
                                <svg class="w-5 h-5 transform group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-bold font-heading mb-6 text-primary flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            {{ trans['Quick Links'] || 'روابط سريعة' }}
                        </h3>
                        <ul class="space-y-3">
                            <li>
                                <Link href="/" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Home'] || 'الرئيسية' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="/about" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['About Us'] || 'من نحن' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="#services" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Services'] || 'خدماتنا' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="#portfolio" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Portfolio'] || 'أعمالنا' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="/contact" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Contact'] || 'اتصل بنا' }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Services Links -->
                    <div>
                        <h3 class="text-lg font-bold font-heading mb-6 text-primary flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ trans['Our Services'] || 'خدماتنا' }}
                        </h3>
                        <ul class="space-y-3">
                            <li>
                                <Link href="/services/branding" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Branding Title'] || 'تصميم الهويات البصرية' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="/services/development" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Development Title'] || 'بناء المواقع والتطبيقات' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="/services/social-media" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['Social Title'] || 'إدارة المحتوى والوسائط' }}
                                </Link>
                            </li>
                            <li>
                                <Link href="/portfolio" class="text-gray-400 hover:text-primary transition-colors flex items-center gap-2 group">
                                    <span class="w-1.5 h-1.5 rounded-full bg-primary/0 group-hover:bg-primary transition-all"></span>
                                    {{ trans['View Portfolio'] || 'معرض أعمالنا' }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Contact Information -->
                    <div>
                        <h3 class="text-lg font-bold font-heading mb-6 text-primary flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            {{ trans['Contact Us'] || 'تواصل معنا' }}
                        </h3>
                        <ul class="space-y-4">
                            <!-- Location -->
                            <li class="flex items-start gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                                    <svg class="w-5 h-5 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm mb-1">الموقع</p>
                                    <p class="text-white font-medium">الرياض، المملكة العربية السعودية</p>
                                </div>
                            </li>

                            <!-- Phone -->
                            <li class="flex items-start gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                                    <svg class="w-5 h-5 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm mb-1">الهاتف</p>
                                    <a href="tel:+966500000000" class="text-white font-medium hover:text-primary transition-colors" dir="ltr">+966 50 000 0000</a>
                                </div>
                            </li>

                            <!-- Email -->
                            <li class="flex items-start gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                                    <svg class="w-5 h-5 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                    <div>
                                    <p class="text-gray-400 text-sm mb-1">البريد الإلكتروني</p>
                                    <a href="mailto:info@rayyij.com" class="text-white font-medium hover:text-primary transition-colors">info@rayyij.com</a>
                                </div>
                            </li>

                            <!-- Working Hours -->
                            <li class="flex items-start gap-3 group">
                                <div class="w-10 h-10 rounded-xl bg-primary/20 flex items-center justify-center flex-shrink-0 group-hover:bg-primary transition-colors duration-300">
                                    <svg class="w-5 h-5 text-primary group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                </div>
                                <div>
                                    <p class="text-gray-400 text-sm mb-1">ساعات العمل</p>
                                    <p class="text-white font-medium">الأحد - الخميس: 9 ص - 6 م</p>
                                    <p class="text-gray-400 text-xs mt-1">الجمعة - السبت: مغلق</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="border-t border-white/10 pt-8 pb-10 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
                    <p class="text-gray-400">
                        &copy; {{ currentYear }} <span class="text-white font-semibold">رائج</span>. {{ trans['All Rights Reserved'] || 'جميع الحقوق محفوظة' }}
                    </p>
                    <div class="flex flex-wrap gap-6">
                        <Link href="#" class="text-gray-400 hover:text-primary transition-colors">
                            {{ trans['Privacy Policy'] || 'سياسة الخصوصية' }}
                        </Link>
                        <Link href="#" class="text-gray-400 hover:text-primary transition-colors">
                            {{ trans['Terms Conditions'] || 'الشروط والأحكام' }}
                        </Link>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>

