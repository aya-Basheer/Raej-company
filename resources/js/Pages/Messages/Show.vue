<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { ref, onMounted, nextTick, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'; // Fallback
import AdminLayout from '@/Layouts/AdminLayout.vue';
import ClientLayout from '@/Layouts/ClientLayout.vue';

const props = defineProps({
    otherUser: Object,
    messages: Array,
});

const page = usePage();
// Determine layout based on role
const Layout = page.props.auth.user.roles.some(r => r.name === 'admin') ? AdminLayout : ClientLayout;

const form = useForm({
    receiver_id: props.otherUser.id,
    content: '',
});

const messagesContainer = ref(null);

const scrollToBottom = async () => {
    await nextTick();
    if (messagesContainer.value) {
        messagesContainer.value.scrollTop = messagesContainer.value.scrollHeight;
    }
};

onMounted(scrollToBottom);
watch(() => props.messages, scrollToBottom, { deep: true });

const submit = () => {
    form.post(route('messages.store'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset('content');
            scrollToBottom();
        },
    });
};
</script>

<template>
    <Head title="الرسائل" />

    <component :is="Layout">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                المحادثة مع {{ otherUser.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg h-[600px] flex flex-col">
                    
                    <!-- Messages Area -->
                    <div ref="messagesContainer" class="flex-1 p-6 overflow-y-auto space-y-4 bg-gray-50 text-right" dir="rtl">
                        <div 
                            v-for="message in messages" 
                            :key="message.id" 
                            class="flex"
                            :class="message.sender_id === $page.props.auth.user.id ? 'justify-start' : 'justify-end'"
                        >
                            <div 
                                class="max-w-[70%] rounded-2xl px-4 py-2 shadow-sm"
                                :class="[
                                    message.sender_id === $page.props.auth.user.id 
                                    ? 'bg-primary text-white rounded-br-none' 
                                    : 'bg-white text-gray-800 rounded-bl-none border'
                                ]"
                            >
                                <p class="text-sm font-medium mb-1 opacity-75 text-xs">
                                    {{ message.sender_id === $page.props.auth.user.id ? 'أنت' : otherUser.name }}
                                </p>
                                <p>{{ message.content }}</p>
                                <p class="text-[10px] mt-1 opacity-70 text-left">
                                    {{ new Date(message.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}) }}
                                </p>
                            </div>
                        </div>
                        
                        <div v-if="messages.length === 0" class="text-center text-gray-400 mt-10">
                            لا توجد رسائل سابقة. ابدأ المحادثة الآن!
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="p-4 bg-white border-t border-gray-100">
                        <form @submit.prevent="submit" class="flex gap-4">
                            <input 
                                v-model="form.content"
                                type="text" 
                                class="flex-1 rounded-xl border-gray-300 focus:border-primary focus:ring focus:ring-primary/20"
                                placeholder="اكتب رسالتك هنا..."
                            >
                            <button 
                                type="submit" 
                                class="bg-primary text-white px-6 py-2 rounded-xl font-bold hover:bg-orange-600 transition-colors disabled:opacity-50"
                                :disabled="form.processing || !form.content.trim()"
                            >
                                إرسال
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </component>
</template>
