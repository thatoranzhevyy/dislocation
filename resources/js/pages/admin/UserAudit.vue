<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import dayjs from 'dayjs';
import 'dayjs/locale/ru'; // русская локаль
import { Check, PenLine, Plus, X } from 'lucide-vue-next';
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'События по пользователям',
        href: dashboard().url,
    },
];
dayjs.locale('ru'); // установить русскую локаль

function formatDate(date: string): string {
    return dayjs(date).format('D MMMM YYYY [в] HH:mm');
}
defineProps<{
    audits: {
        id: number;
        created_at: string;
        event: string;
        user?: { name: string } | null;
        auditable?: { name: string; email: string } | null;
        old_values: Record<string, any>;
        new_values: Record<string, any>;
    }[];
}>();
function stringify(value: any): string {
    if (typeof value === 'object' && value !== null) {
        return JSON.stringify(value);
    }
    return value ?? 'null';
}
</script>

<template>
    <Head title="События по пользователям" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="mx-auto max-w-3xl space-y-2 overflow-x-auto p-4">
            <div class="w-full">
                <div class="flex items-center gap-2">
                    <div class="text-xl font-semibold">Журнал активности пользователей</div>
                </div>
                <div>
                    <div v-for="audit in audits" :key="audit.id" class="flex items-center gap-2 py-2">
                        <template v-if="audit.event === 'deleted'">
                            <div class="flex size-8 min-h-8 min-w-8 items-center justify-center self-start rounded-full bg-blue-300">
                                <X class="h-6 w-6 text-white" />
                            </div>
                            <p class="text-sm">
                                <span class="font-semibold">{{ audit.old_values?.name }}</span> удалил свой аккаунт
                                · {{ formatDate(audit.created_at) }}
                            </p>
                        </template>
                        <template v-if="audit.event === 'updated'">
                            <template v-if="audit.old_values.verified_at || audit.new_values.verified_at">
                                <template v-if="audit.new_values.verified_at">
                                    <div class="flex size-8 min-h-8 min-w-8 items-center justify-center self-start rounded-full bg-green-300">
                                        <Check class="h-6 w-6 text-white" />
                                    </div>
                                    <p class="text-sm">
                                        <span class="font-semibold">{{ audit.user?.name }}</span> разрешил доступ на сайт для сотрудника
                                        <span class="font-semibold">{{ audit.auditable?.name }}</span>
                                        ·{{ formatDate(audit.created_at) }}
                                    </p>
                                </template>
                                <template v-else>
                                    <div class="flex size-8 min-h-8 min-w-8 items-center justify-center self-start rounded-full bg-red-300">
                                        <X class="h-6 w-6 text-white" />
                                    </div>
                                    <p class="text-sm">
                                        <span class="font-semibold">{{ audit.user?.name }}</span> запретил доступ на сайт для сотрудника
                                        <span class="font-semibold">{{ audit.auditable?.name }}</span>
                                        · {{ formatDate(audit.created_at) }}
                                    </p>
                                </template>
                            </template>
                            <template v-else>
                                <div class="flex size-8 min-h-8 min-w-8 items-center justify-center self-start rounded-full bg-amber-300">
                                    <PenLine class="h-6 w-6 text-white" />
                                </div>
                                <p class="text-sm">
                                    <span class="font-semibold">{{ audit.auditable?.name ?? 'Система' }}</span>
                                    <span v-for="(newValue, key) in audit.new_values" :key="key">
                                        поле <strong>{{ key }}</strong> изменено c
                                        <span class="font-semibold">{{ stringify(audit.old_values[key]) }}</span> на
                                        <span class="font-semibold">{{ stringify(newValue) }}</span>
                                    </span>
                                    · {{ formatDate(audit.created_at) }}
                                </p>
                            </template>
                        </template>
                        <template v-if="audit.event === 'created'">
                            <div class="flex size-8 min-h-8 min-w-8 items-center justify-center self-start rounded-full bg-blue-300">
                                <Plus class="h-6 w-6 text-white" />
                            </div>
                            <p class="text-sm">
                                <span class="font-semibold">{{ audit.new_values?.name }}</span> с почтой
                                <span class="font-semibold">{{ audit.new_values?.email }}</span> был зарегестрирован ·{{
                                    formatDate(audit.created_at)
                                }}
                            </p>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
