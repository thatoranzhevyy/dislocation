<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { dislocation_imports_store } from '@/routes';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

defineProps({
    imports: Object,
});
const file = ref(null);
const processing = ref(false);
const fileInput = ref();

const onFileChange = (e) => {
    file.value = e.target.files?.[0] ?? null;
};

const submit = async () => {
    if (!file.value) return;
    processing.value = true;
    const form = new FormData();
    form.append('file', file.value);

    try {
        await router.post(dislocation_imports_store(), form, {
            forceFormData: true,
            onFinish: () => (processing.value = false),
        });
        file.value = null;
        if (fileInput.value) fileInput.value.value = '';
    } catch (e) {
        processing.value = false;
    }
};
</script>

<template>
    <Head title="Импорт дислокации" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
                    <div class="flex h-full flex-col justify-between p-2">
                        <form @submit.prevent="submit" class="flex h-full flex-col justify-between">
                            <div class="space-y-2">
                                <Label for="file">Загрузка дислокации (.xlsx)</Label>
                                <Input ref="fileInput" id="file" type="file" accept=".xlsx" @change="onFileChange" :disabled="processing" />

                                <p class="text-xs text-muted-foreground">
                                    Имя файла должно содержать дату (например: <code>report_2025-09-12.xlsx</code> или
                                    <code>Отчет 12.09.2025.xlsx</code>).
                                </p>
                            </div>
                            <Button type="submit" :disabled="!file || processing">
                                {{ processing ? 'Загрузка...' : 'Загрузить' }}
                                <span v-if="file" class="text-sm text-muted-foreground">
                                    {{ file.name }}
                                </span>
                            </Button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border">
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-semibold">История импортов</h1>
                    </div>
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="py-2">ID</th>
                                <th>Имя файла</th>
                                <th>Дата файла</th>
                                <th>Статус</th>
                                <th>Строк</th>
                                <th>Начато</th>
                                <th>Завершено</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="imp in imports.data" :key="imp.id" class="border-b">
                                <td class="py-2">{{ imp.id }}</td>
                                <td>{{ imp.original_name }}</td>
                                <td>{{ imp.file_date ?? '—' }}</td>
                                <td>{{ imp.status }}</td>
                                <td>{{ imp.rows_count }}</td>
                                <td>{{ imp.started_at ?? '—' }}</td>
                                <td>{{ imp.finished_at ?? '—' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="text-sm text-muted-foreground">Показано {{ imports.data.length }} из {{ imports.total }}</div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
