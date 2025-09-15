<script setup lang="ts">
import UsersTable, { User } from '@/components/UsersTable.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Управление пользователями',
        href: dashboard().url,
    },
];

defineProps<{
    users: User[];
    total: number;
}>();
</script>

<template>
    <Head title="Управление пользователями" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto w-full space-y-2 overflow-x-auto p-4">
            <UsersTable :users="users" />
        </div>
    </AppLayout>
</template>
