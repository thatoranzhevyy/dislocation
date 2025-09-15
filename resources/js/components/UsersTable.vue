<script setup lang="ts">
import { Avatar, AvatarImage } from '@/components/ui/avatar';
import { valueUpdater } from '@/lib/utils';
import type { ColumnDef, ColumnFiltersState, ExpandedState, GlobalFilterFn, SortingState, VisibilityState } from '@tanstack/vue-table';
import {
    FlexRender,
    getCoreRowModel,
    getExpandedRowModel,
    getFilteredRowModel,
    getPaginationRowModel,
    getSortedRowModel,
    useVueTable,
} from '@tanstack/vue-table';
import axios from 'axios';
import { ArrowUpDown } from 'lucide-vue-next';
import { h, ref, shallowRef, watch } from 'vue';

import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { router } from '@inertiajs/vue3';

export interface User {
    id: string;
    name: string;
    email: string;
    role: string;
    email_verified_at: string | null;
    verified_at: string | null;
    password: string;
    created_at: string;
    updated_at: string;
    google_id: string | null;
    avatar: string | null;
}

// Получаем пользователей пропсом
const { users } = defineProps<{ users: User[] }>();

// Создаем локальное реактивное хранилище для данных
const data = shallowRef<User[]>([]);

// Обновляем data при изменении пропса users
watch(
    () => users,
    (newUsers) => {
        data.value = newUsers;
    },
    { immediate: true },
);

const columns: ColumnDef<User>[] = [
    {
        id: 'avatar',
        header: '',
        enableHiding: false,
        cell: ({ row }) => {
            const user = row.original;
            return h(
                Avatar,
                { class: 'h-8 w-8 overflow-hidden rounded-lg' },
                {
                    default: () => [h(AvatarImage, { src: user.avatar ?? '', alt: user.name })],
                },
            );
        },
        enableSorting: false,
    },
    {
        id: 'name',
        header: 'Имя',
        enableHiding: false,
        cell: ({ row }) => {
            const name = row.original.name;
            return h('div', { class: 'break-words whitespace-normal' }, name);
        },
        enableSorting: true,
    },
    {
        accessorKey: 'email',
        enableHiding: false,
        header: ({ column }) => {
            return h(
                Button,
                {
                    variant: 'ghost',
                    onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
                },
                () => ['Email', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })],
            );
        },
        cell: ({ row }) => h('div', { class: 'lowercase' }, row.getValue('email')),
    },
    {
        accessorKey: 'verified_at',
        header: ({ column }) => {
            return h(
                Button,
                {
                    variant: 'ghost',
                    onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
                },
                () => ['Активность', h(ArrowUpDown, { class: 'ml-2 h-4 w-4' })],
            );
        },
        sortingFn: (rowA, rowB) => {
            const a = rowA.original.verified_at ? 1 : 0;
            const b = rowB.original.verified_at ? 1 : 0;
            return a - b;
        },
        cell: ({ row }) => h('div', row.getValue('verified_at') ? 'Да' : 'Нет'),
        enableSorting: true,
    },
    {
        accessorKey: 'created_at',
        header: 'Дата регистрации',
        cell: ({ row }) => h('div', new Date(row.getValue('created_at')).toLocaleDateString()),
    },
    {
        id: 'verify_toggle',
        header: 'Доступ на сайт',
        enableHiding: false,
        cell: ({ row }) => {
            const user = row.original;
            const isVerified = !!user.verified_at;
            if (user.role === 'admin') return false;
            return h(
                Button,
                {
                    variant: isVerified ? 'destructive' : 'default',
                    disabled: false,
                    onClick: async () => {
                        try {
                            const response = await axios.put(`/users/${user.id}/toggle-verify`);

                            // Найди и обнови пользователя в локальных данных
                            const updatedUser = response.data.user;
                            const index = data.value.findIndex((u) => u.id === updatedUser.id);
                            if (index !== -1) {
                                data.value[index] = updatedUser;
                            }
                            router.reload({ only: ['users'] });
                        } catch (error) {
                            console.error('Ошибка при обновлении верификации:', error);
                        }
                    },
                },
                () => (isVerified ? 'Деактивировать' : 'Активировать'),
            );
        },
    },
];

const sorting = ref<SortingState>([]);
const columnFilters = ref<ColumnFiltersState>([]);
const columnVisibility = ref<VisibilityState>({});
const rowSelection = ref({});
const expanded = ref<ExpandedState>({});
const globalFilter = ref<string>('');

// Функция для фильтрации по name и email
const fuzzyFilter: GlobalFilterFn<User> = (row, _columnId, filterValue: string) => {
    const { name, email } = row.original;
    const combined = `${name} ${email}`.toLowerCase();
    return combined.includes(filterValue.toLowerCase());
};

const table = useVueTable({
    data,
    columns,
    getCoreRowModel: getCoreRowModel(),
    getPaginationRowModel: getPaginationRowModel(),
    getSortedRowModel: getSortedRowModel(),
    getFilteredRowModel: getFilteredRowModel(),
    getExpandedRowModel: getExpandedRowModel(),
    onSortingChange: (updaterOrValue) => valueUpdater(updaterOrValue, sorting),
    onColumnFiltersChange: (updaterOrValue) => valueUpdater(updaterOrValue, columnFilters),
    onColumnVisibilityChange: (updaterOrValue) => valueUpdater(updaterOrValue, columnVisibility),
    onRowSelectionChange: (updaterOrValue) => valueUpdater(updaterOrValue, rowSelection),
    onExpandedChange: (updaterOrValue) => valueUpdater(updaterOrValue, expanded),
    globalFilterFn: fuzzyFilter,
    onGlobalFilterChange: (updaterOrValue) => valueUpdater(updaterOrValue, globalFilter),
    state: {
        get sorting() {
            return sorting.value;
        },
        get columnFilters() {
            return columnFilters.value;
        },
        get columnVisibility() {
            return columnVisibility.value;
        },
        get rowSelection() {
            return rowSelection.value;
        },
        get expanded() {
            return expanded.value;
        },
        get globalFilter() {
            return globalFilter.value;
        },
    },
});
</script>

<template>
    <div class="w-full">
        <div class="flex items-center gap-2 py-4">
            <div class="text-xl leading-none font-semibold">
                Все пользователи <span class="text-neutral-600">({{ table.getFilteredRowModel().rows.length }})</span>
            </div>
            <div class="ml-auto flex gap-2">
                <Input class="max-w-52" placeholder="Поиск" :model-value="globalFilter" @update:model-value="globalFilter = $event" />
            </div>
        </div>
        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                        <TableHead v-for="header in headerGroup.headers" :key="header.id">
                            <FlexRender v-if="!header.isPlaceholder" :render="header.column.columnDef.header" :props="header.getContext()" />
                        </TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <template v-if="table.getRowModel().rows?.length">
                        <template v-for="row in table.getRowModel().rows" :key="row.id">
                            <TableRow :data-state="row.getIsSelected() && 'selected'">
                                <TableCell v-for="cell in row.getVisibleCells()" :key="cell.id">
                                    <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                                </TableCell>
                            </TableRow>
                            <TableRow v-if="row.getIsExpanded()">
                                <TableCell :colspan="row.getAllCells().length">
                                    {{ JSON.stringify(row.original) }}
                                </TableCell>
                            </TableRow>
                        </template>
                    </template>

                    <TableRow v-else>
                        <TableCell :colspan="columns.length" class="h-24 text-center"> Нет пользователей. </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div class="flex items-center justify-end space-x-2 py-4">
            <div class="flex-1 text-sm text-muted-foreground">{{ table.getFilteredRowModel().rows.length }} пользлвателей</div>
            <div class="space-x-2">
                <Button variant="outline" size="sm" :disabled="!table.getCanPreviousPage()" @click="table.previousPage()"> Назад </Button>
                <Button variant="outline" size="sm" :disabled="!table.getCanNextPage()" @click="table.nextPage()"> Вперед </Button>
            </div>
        </div>
    </div>
</template>
