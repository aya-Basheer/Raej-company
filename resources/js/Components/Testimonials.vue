<script setup>
import { ref, onMounted } from 'vue';

// Placeholder Data
const testimonials = [
    {
        id: 1,
        name: 'سارة خالد',
        role: 'مؤسسة متجر أزياء',
        content: 'تعامل راقي واحترافية عالية في تنفيذ العمل. الهوية البصرية الجديدة نقلت مشروعي لمستوى آخر تماماً. شكراً فريق رائج!',
        avatar: 'https://ui-avatars.com/api/?name=Sara+Khalid&background=FF9013&color=fff',
        rating: 5
    },
    {
        id: 2,
        name: 'محمد العتيبي',
        role: 'رائد أعمال',
        content: 'أنصح وبشدة بالتعامل معهم. سرعة في التنفيذ وجودة في المخرجات وتفهم كامل لاحتياجات المشروع التقنية.',
        avatar: 'https://ui-avatars.com/api/?name=Mohamed+Otaibi&background=3A6F43&color=fff',
        rating: 5
    },
    {
        id: 3,
        name: 'نورة السعيد',
        role: 'مديرة تسويق',
        content: 'فريق مبدع وخلاق، ساعدونا في إدارة حملتنا التسويقية وكانت النتائج مبهرة، زيادة في المبيعات بنسبة 40%.',
        avatar: 'https://ui-avatars.com/api/?name=Noura+Saeed&background=333&color=fff',
        rating: 4
    }
];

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
                }
            });
        },
        { threshold: 0.1 }
    );

    if (sectionRef.value) {
        observer.observe(sectionRef.value);
    }
});
</script>

<template>
    <section 
        ref="sectionRef"
        class="py-24 lg:py-32 bg-gradient-to-b from-gray-50 via-white to-gray-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 relative overflow-hidden"
    >
        <!-- Background Decorations -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-primary/5 rounded-full blur-3xl -ml-48 -mt-48"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-secondary/5 rounded-full blur-3xl -mr-48 -mb-48"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary/3 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div 
                class="text-center mb-20 transition-all duration-1000"
                :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
            >
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-secondary/10 text-secondary text-sm font-bold tracking-wider uppercase mb-6">
                    <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                    آراء العملاء
                </div>
                <h2 class="text-4xl sm:text-5xl lg:text-6xl font-bold font-heading text-dark dark:text-white mb-6 leading-tight">
                    ماذا يقولون عنا؟
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary via-secondary to-primary mx-auto rounded-full mb-6"></div>
                <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                    ثقة عملائنا هي دليل نجاحنا. اكتشف تجاربهم معنا
                </p>
            </div>

            <!-- Testimonials Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-10">
                <div 
                    v-for="(testimonial, index) in testimonials" 
                    :key="testimonial.id"
                    class="group relative bg-white dark:bg-gray-800 rounded-3xl p-8 lg:p-10 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 dark:border-gray-700/50 overflow-hidden"
                    :class="isVisible ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                    :style="{ transitionDelay: `${index * 200}ms` }"
                >
                    <!-- Gradient Background on Hover -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-transparent to-secondary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <!-- Quote Icon -->
                    <div class="absolute top-6 right-6 text-gray-100 dark:text-gray-800 group-hover:text-primary/20 transition-colors duration-500">
                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21L14.017 18C14.017 16.8954 14.8742 16 15.9296 16H19.9659L19.9882 10.0278C19.9546 6.89326 17.5255 4.97491 14.3986 4.97491V2.96918C19.1432 2.96918 21.9961 5.96877 21.9961 10.4578V21H14.017ZM6.61078 21L6.61078 18C6.61078 16.8954 7.46803 16 8.52341 16H12.5598L12.582 10.0278C12.5484 6.89326 10.1193 4.97491 6.9924 4.97491V2.96918C11.7371 2.96918 14.59 5.96877 14.59 10.4578V21H6.61078Z" />
                        </svg>
                    </div>

                    <div class="relative z-10">
                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1 mb-6">
                            <svg 
                                v-for="i in 5" 
                                :key="i" 
                                class="w-5 h-5 transition-transform duration-300"
                                :class="[
                                    i <= testimonial.rating 
                                        ? 'text-yellow-400 fill-yellow-400' 
                                        : 'text-gray-200 dark:text-gray-700 fill-gray-200 dark:fill-gray-700',
                                    'group-hover:scale-110'
                                ]"
                                viewBox="0 0 20 20"
                            >
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>

                        <!-- Content -->
                        <p class="text-gray-600 dark:text-gray-300 mb-8 leading-relaxed text-base lg:text-lg relative">
                            <span class="text-4xl text-primary/20 dark:text-primary/10 font-serif absolute -top-2 -right-2 leading-none">"</span>
                            <span class="relative z-10">{{ testimonial.content }}</span>
                        </p>

                        <!-- Author Info -->
                        <div class="flex items-center gap-4 pt-6 border-t border-gray-100 dark:border-gray-700/50">
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-primary to-secondary rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-500 blur-sm"></div>
                                <img 
                                    :src="testimonial.avatar" 
                                    :alt="testimonial.name" 
                                    class="relative w-14 h-14 rounded-full shadow-lg ring-2 ring-gray-100 dark:ring-gray-700 group-hover:ring-primary/50 transition-all duration-500 group-hover:scale-110" 
                                />
                            </div>
                            <div>
                                <h4 class="font-bold text-dark dark:text-white text-lg mb-1 group-hover:text-primary transition-colors duration-300">
                                    {{ testimonial.name }}
                                </h4>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ testimonial.role }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Decorative Corner -->
                    <div class="absolute bottom-0 left-0 w-24 h-24 bg-gradient-to-tr from-primary/5 to-transparent rounded-tr-full opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                </div>
            </div>
        </div>
    </section>
</template>
