<script setup>
import MobileLayout from '@/Layouts/MobileLayout.vue';
import { Head } from '@inertiajs/vue3';

// 接收 Controller 傳來的 logs 資料
defineProps({ logs: Array });

// 簡單的時間格式化函數
const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('zh-TW', { month: 'numeric', day: 'numeric', hour: '2-digit', minute: '2-digit' });
};
</script>

<template>
    <Head title="歷史紀錄" />

    <MobileLayout>
        <template #header>飲食歷程</template>

        <div v-if="logs.length === 0" class="text-center py-20">
            <div class="text-6xl mb-4">🍽️</div>
            <h3 class="text-gray-500 font-medium">還沒有任何紀錄</h3>
            <p class="text-gray-400 text-sm mt-2">快去拍下你的第一餐吧！</p>
        </div>

        <div v-else class="space-y-4">
            <div v-for="log in logs" :key="log.id" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex">

                <div class="w-1/3 relative">
                    <img :src="`/storage/${log.image_path}`" class="absolute inset-0 w-full h-full object-cover">
                </div>

                <div class="w-2/3 p-4 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="text-xs text-gray-400">{{ formatDate(log.created_at) }}</span>

                            <span v-if="log.coach_type === 'meme'" class="px-2 py-0.5 bg-red-100 text-red-600 text-xs rounded-full">😈 毒舌</span>
                            <span v-else class="px-2 py-0.5 bg-indigo-100 text-indigo-600 text-xs rounded-full">🥰 溫柔</span>
                        </div>

                        <p class="text-sm text-gray-600 line-clamp-2">
                            {{ log.ai_response || 'AI 分析中...' }}
                        </p>
                    </div>

                    <div class="mt-3 flex items-baseline">
                        <span class="text-xl font-bold mr-1"
                              :class="log.estimated_calories > 800 ? 'text-red-500' : 'text-gray-800'">
                            {{ log.estimated_calories }}
                        </span>
                        <span class="text-xs text-gray-400">kcal</span>
                    </div>
                </div>
            </div>
        </div>

    </MobileLayout>
</template>