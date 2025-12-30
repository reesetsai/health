<script setup>
import MobileLayout from '@/Layouts/MobileLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    todayCalories: Number,      // 今日攝取
    remainingCalories: Number   // 剩餘扣打
});
</script>

<template>
    <Head title="首頁" />

    <MobileLayout>
        <template #header>今日概況</template>

        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-6 text-white mb-6 shadow-lg">
            <h2 class="text-xl font-bold mb-1">早安，{{ $page.props.auth.user.name }}！</h2>
            <p class="text-indigo-100 text-sm">今天也要維持健康喔 💪</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center">
                <span class="text-gray-400 text-xs mb-1">今日攝取</span>
                <span class="text-2xl font-bold text-gray-800">{{ todayCalories }}</span>
                <span class="text-xs text-gray-400">kcal</span>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex flex-col items-center">
                <span class="text-gray-400 text-xs mb-1">剩餘扣打</span>
                <span class="text-2xl font-bold text-green-500">{{ remainingCalories }}</span>
                <span class="text-xs text-gray-400">kcal</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                <span class="text-2xl">🍽️</span>
            </div>
            <h3 class="text-gray-800 font-medium mb-1">還沒有飲食紀錄</h3>
            <p class="text-gray-400 text-sm mb-4">拍張照，讓 AI 教練幫你算熱量</p>

            <Link :href="route('upload')" class="inline-block px-6 py-2 bg-indigo-50 text-indigo-600 rounded-full text-sm font-medium hover:bg-indigo-100 transition">
                立即紀錄
            </Link>
        </div>

    </MobileLayout>
</template>