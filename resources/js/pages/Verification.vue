<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AuthBase from '@/layouts/AuthLayout.vue';
import { dashboard, logout } from '@/routes';
import { Head, Link, router } from '@inertiajs/vue3';
import { LogOut, MessageCircle, RotateCwIcon } from 'lucide-vue-next';

const handleLogout = () => {
    router.flushAll();
};
</script>

<template>
    <Head title="Доступ закрыт" />
    <AuthBase
        title="Доступ к сайту временно ограничен"
        description="Вы ещё не получили доступ к сайту. Ожидайте одобрения от администратора. Пожалуйста, периодически обновляйте страницу, чтобы проверить, открыт ли доступ."
    >
        <div class="flex flex-col gap-2">
            <Link class="block w-full" :href="dashboard()">
                <Button class="w-full">
                    <RotateCwIcon class="h-4 w-4" />
                    Обновить страницу
                </Button>
            </Link>

            <Button class="w-full" variant="secondary" :disabled="true">
                <MessageCircle class="h-4 w-4" />
                Связаться с Администратором
            </Button>

            <Link class="block w-full" :href="logout()" @click="handleLogout">
                <Button class="w-full" variant="secondary">
                    <LogOut class="h-4 w-4" />
                    Выйти из Аккаунта
                </Button>
            </Link>
        </div>
    </AuthBase>
</template>
