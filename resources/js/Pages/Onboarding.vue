<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    gender: 'male',
    birth_year: '',
    height: '',
    weight: '',
    body_fat: '',
    activity_multiplier: 1.2, // 預設久坐
});

const submit = () => {
    form.post(route('onboarding.store'));
};
</script>

<template>
    <div class="min-h-screen bg-gray-100 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6">
            <h1 class="text-2xl font-bold text-center text-gray-800 mb-2">建立你的檔案</h1>
            <p class="text-gray-500 text-center text-sm mb-6">讓我們計算你需要多少熱量才能生存。</p>

            <form @submit.prevent="submit" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <label class="border rounded p-3 text-center cursor-pointer"
                        :class="form.gender === 'male' ? 'bg-indigo-50 border-indigo-500 text-indigo-700' : 'border-gray-200'">
                        <input type="radio" value="male" v-model="form.gender" class="hidden"> 🙋‍♂️ 男生
                    </label>
                    <label class="border rounded p-3 text-center cursor-pointer"
                        :class="form.gender === 'female' ? 'bg-pink-50 border-pink-500 text-pink-700' : 'border-gray-200'">
                        <input type="radio" value="female" v-model="form.gender" class="hidden"> 🙋‍♀️ 女生
                    </label>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">出生年份</label>
                        <input v-model="form.birth_year" type="number" placeholder="1990" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                    </div>
                    <div>
                         <label class="block text-sm font-medium text-gray-700">體脂率 % (選填)</label>
                        <input v-model="form.body_fat" type="number" placeholder="20" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">身高 (cm)</label>
                        <input v-model="form.height" type="number" placeholder="175" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">體重 (kg)</label>
                        <input v-model="form.weight" type="number" placeholder="70" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">日常活動量</label>
                    <select v-model="form.activity_multiplier" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 p-2 border">
                        <option value="1.2">🛋️ 久坐 (辦公室工作，幾乎不運動)</option>
                        <option value="1.375">🚶 輕度 (每週運動 1-3 天)</option>
                        <option value="1.55">🏃 中度 (每週運動 3-5 天)</option>
                        <option value="1.725">🏋️ 高度 (每週運動 6-7 天)</option>
                    </select>
                </div>

                <button type="submit" :disabled="form.processing" class="w-full bg-indigo-600 text-white py-3 rounded-lg font-bold hover:bg-indigo-700 transition duration-200">
                    計算我的代謝 (TDEE)
                </button>
            </form>
        </div>
    </div>
</template>