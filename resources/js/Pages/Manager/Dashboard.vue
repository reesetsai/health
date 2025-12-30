<script setup>
import ManagerLayout from '@/Layouts/ManagerLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ stats: Object });
</script>

<template>
    <Head title="營運概況" />

    <ManagerLayout>
        <template #header>
            營運儀表板
        </template>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                    👥
                </div>
                <div>
                    <p class="text-sm text-gray-500">總會員數</p>
                    <p class="text-2xl font-bold text-gray-800">{{ stats.total_users }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                    📝
                </div>
                <div>
                    <p class="text-sm text-gray-500">累積飲食紀錄</p>
                    <p class="text-2xl font-bold text-gray-800">{{ stats.total_logs }}</p>
                </div>
            </div>

             <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600 mr-4">
                    📸
                </div>
                <div>
                    <p class="text-sm text-gray-500">今日上傳</p>
                    <p class="text-2xl font-bold text-gray-800">0</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 min-h-[300px]">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">系統公告 / 待辦事項</h3>
            <p class="text-gray-500">目前沒有待辦事項。</p>
        </div>

    </ManagerLayout>
</template>