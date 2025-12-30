<script setup>
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

// 控制側邊欄在手機版的開關
const showingSidebar = ref(false);
const user = usePage().props.auth.user;

// 側邊欄選單設定 (以後要加功能改這裡就好)
const navigation = [
    { name: '營運儀表板', route: 'manager.dashboard', icon: '📊' },
    { name: '會員列表', route: 'manager.members', icon: '👥' }, // 預留
    { name: '飲食紀錄審核', route: 'manager.logs', icon: '🥗' }, // 預留
];
</script>

<template>
    <div class="min-h-screen bg-gray-50 flex">

        <div v-show="showingSidebar" class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden" @click="showingSidebar = false"></div>

        <aside :class="[
            'fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white transition-transform duration-300 transform lg:translate-x-0 lg:static lg:inset-0',
            showingSidebar ? 'translate-x-0' : '-translate-x-full'
        ]">
            <div class="flex items-center justify-center h-16 bg-slate-800 shadow-md">
                <span class="text-xl font-bold tracking-wider">🔥 熱量教練後台</span>
            </div>

            <nav class="mt-5 px-4 space-y-2">
                <Link v-for="item in navigation"
                      :key="item.name"
                      :href="route(item.route)"
                      class="flex items-center px-4 py-3 text-sm font-medium rounded-md transition-colors duration-200"
                      :class="route().current(item.route) ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                >
                    <span class="mr-3 text-lg">{{ item.icon }}</span>
                    {{ item.name }}
                </Link>
            </nav>

            <div class="absolute bottom-0 w-full p-4 border-t border-slate-800">
                <Link :href="route('logout')" method="post" as="button" class="flex items-center w-full px-4 py-2 text-sm text-slate-400 hover:text-white transition-colors">
                    <span class="mr-3">🚪</span> 登出系統
                </Link>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-6">
                <button @click="showingSidebar = true" class="text-gray-500 focus:outline-none lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <h2 class="text-lg font-semibold text-gray-800">
                    <slot name="header" />
                </h2>

                <div class="flex items-center">
                    <span class="text-sm text-gray-600 mr-2">Hi, {{ user.name }}</span>
                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                        {{ user.name.charAt(0) }}
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <slot />
            </main>
        </div>
    </div>
</template>