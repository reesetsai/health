<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

// 判斷目前在哪個頁面，用來亮起底部圖示
const activeTab = ref(route().current());
</script>

<template>
    <div class="min-h-screen bg-gray-50 pb-20"> <header class="bg-white shadow-sm sticky top-0 z-10">
            <div class="max-w-md mx-auto px-4 h-14 flex items-center justify-between">
                <h1 class="text-lg font-bold text-gray-800">
                    <slot name="header">熱量教練</slot>
                </h1>
                <div class="text-sm text-gray-500">
                    {{ $page.props.auth.user.name }}
                </div>
            </div>
        </header>

        <main class="max-w-md mx-auto px-4 py-6">
            <slot />
        </main>

        <nav class="fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 z-50">
            <div class="max-w-md mx-auto flex justify-around items-center h-16">

                <Link :href="route('dashboard')"
                      class="flex flex-col items-center justify-center w-full h-full space-y-1"
                      :class="route().current('dashboard') ? 'text-indigo-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="text-xs">首頁</span>
                </Link>

                <div class="relative -top-5">
                    <Link :href="route('upload')"
                          class="flex items-center justify-center w-14 h-14 bg-indigo-600 rounded-full text-white shadow-lg transform active:scale-95 transition">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </Link>
                </div>

                <Link :href="route('history')"
                      class="flex flex-col items-center justify-center w-full h-full space-y-1"
                      :class="route().current('history') ? 'text-indigo-600' : 'text-gray-400 hover:text-gray-600'">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <span class="text-xs">紀錄</span>
                </Link>
            </div>
        </nav>
    </div>
</template>