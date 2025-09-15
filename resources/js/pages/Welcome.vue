<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    status?: string;
}>();

const processing = ref(false);

function handleLoginClick() {
    processing.value = true;
    window.location.href = '/auth/google';
}
</script>

<template>
    <AuthBase
        title="Вход в аккаунт"
        description="Используйте свою учетную запись Google для входа. Мы не получаем доступ к вашей почте и не рассылаем спам."
    >
        <Head title="Вход" />

        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
            {{ status }}
        </div>
        <Button type="submit" class="mt-4 w-full" :tabindex="4" :disabled="processing" @click="handleLoginClick">
            Войти через Google
            <LoaderCircle v-if="processing" class="h-4 w-4 animate-spin" />
        </Button>
    </AuthBase>
</template>
