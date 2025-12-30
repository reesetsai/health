<script setup>
import MobileLayout from '@/Layouts/MobileLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

// 使用 Inertia 的 useForm 處理表單
const form = useForm({
    image: null,
    coach_type: 'positive', // 預設溫柔教練
});

// 用來顯示圖片預覽
const photoPreview = ref(null);
const fileInput = ref(null);

// 當使用者選擇照片時觸發
const updatePhotoPreview = () => {
    const photo = fileInput.value.files[0];

    if (!photo) return;

    // 將檔案放入 form
    form.image = photo;

    // 建立預覽連結
    const reader = new FileReader();
    reader.onload = (e) => {
        photoPreview.value = e.target.result;
    };
    reader.readAsDataURL(photo);
};

// 送出表單
const submit = () => {
    form.post(route('upload.store'), {
        forceFormData: true, // 上傳檔案必須開啟
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <MobileLayout>
        <template #header>拍照紀錄</template>

        <form @submit.prevent="submit" class="space-y-6">

            <div class="mt-4">
                <input
                    ref="fileInput"
                    type="file"
                    class="hidden"
                    accept="image/*"
                    capture="environment"
                    @change="updatePhotoPreview"
                >

                <div
                    class="w-full aspect-square bg-gray-100 rounded-2xl border-2 border-dashed border-gray-300 flex flex-col items-center justify-center cursor-pointer overflow-hidden relative"
                    @click="fileInput.click()"
                >
                    <img v-if="photoPreview" :src="photoPreview" class="absolute inset-0 w-full h-full object-cover">

                    <div v-else class="text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-sm">點擊拍攝或上傳食物</span>
                    </div>
                </div>
                <p v-if="form.errors.image" class="text-red-500 text-xs mt-1">{{ form.errors.image }}</p>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mb-2 block">選擇教練風格</label>
                <div class="grid grid-cols-2 gap-4">
                    <div
                        @click="form.coach_type = 'positive'"
                        class="border rounded-xl p-4 text-center cursor-pointer transition"
                        :class="form.coach_type === 'positive' ? 'border-indigo-500 bg-indigo-50 ring-2 ring-indigo-200' : 'border-gray-200'"
                    >
                        <div class="text-2xl mb-1">🥰</div>
                        <div class="font-bold text-gray-800">溫柔鼓勵</div>
                        <div class="text-xs text-gray-500">愛的教育，不離不棄</div>
                    </div>

                    <div
                        @click="form.coach_type = 'meme'"
                        class="border rounded-xl p-4 text-center cursor-pointer transition"
                        :class="form.coach_type === 'meme' ? 'border-red-500 bg-red-50 ring-2 ring-red-200' : 'border-gray-200'"
                    >
                        <div class="text-2xl mb-1">😈</div>
                        <div class="font-bold text-gray-800">迷因</div>
                        <div class="text-xs text-gray-500">幽默風趣，用梗圖說話</div>
                    </div>
                </div>
            </div>

            <button
                type="submit"
                :disabled="form.processing"
                class="w-full py-4 bg-indigo-600 text-white rounded-xl font-bold text-lg shadow-lg hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
            >
                <svg v-if="form.processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                {{ form.processing ? '分析中...' : '開始分析熱量' }}
            </button>

        </form>
    </MobileLayout>
</template>