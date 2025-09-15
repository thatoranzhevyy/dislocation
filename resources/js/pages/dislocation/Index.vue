<script setup lang="ts">
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head } from '@inertiajs/vue3';
import {
    Table, TableHeader, TableBody, TableRow, TableHead, TableCell, TableCaption
} from '@/components/ui/table'

type DislocationRow = {
    id: number
    container: string | null
    wagon_number: string
    wagon_type: string | null
    status: string | null
    comment: string | null
    invoice_number: string | null
    idle_days: string | null
    departed_at: string | null
    origin_country: string | null
    origin_station: string | null
    origin_station_code: string | null
    last_op_country: string | null
    last_op_station: string | null
    last_op_station_code: string | null
    last_operation: string | null
    last_operation_at: string | null
    dest_country: string | null
    dest_station: string | null
    dest_station_code: string | null
    dest_arrival_actual_at: string | null
    dest_distance_km: string | null
    cargo: string | null
    train_index: string | null
    train_index_text: string | null
    main_group: string | null
    load_status: string | null
    cargo_weight_t: string | null
    customs_entry_at: string | null
    shipper_name: string | null
    consignee_name: string | null
    delivery_deadline_violation: string | null
    current_repair_type: string | null
    cargo_name: string | null
    wagon_capacity_t: string | null
    next_repair_at: string | null
    wagon_model: string | null
    owner: string | null
    platform_owner: string | null
    containers_owners: string | null
    created_at: string
    updated_at: string
}

const props = defineProps<{
    dislocations: DislocationRow[]
}>()

// Заголовки колонок — твои русские названия из XLSX
const LABELS: Record<keyof DislocationRow, string> = {
    id: 'ID',
    container: 'Контейнер',
    wagon_number: 'Номер вагона / контейнера',
    wagon_type: 'Тип вагона',
    status: 'СТАТУС',
    comment: 'Ваш комментарий к вагону',
    invoice_number: '№ накладной',
    idle_days: 'Дни без движения',
    departed_at: 'Дата и время отправки',
    origin_country: 'Страна станции отправления',
    origin_station: 'Станция отправления',
    origin_station_code: 'Код станции отправления',
    last_op_country: 'Страна последней операции',
    last_op_station: 'Станция последней операции',
    last_op_station_code: 'Код станции последней операции',
    last_operation: 'Операция',
    last_operation_at: 'Дата и время последней операции',
    dest_country: 'Страна станции назначения',
    dest_station: 'Станция назначения',
    dest_station_code: 'Код станции назначения',
    dest_arrival_actual_at: 'Дата и время фактического прибытия на станцию назначения',
    dest_distance_km: 'Расстояние до станции назначения, км',
    cargo: 'Груз',
    train_index: 'Индекс поезда',
    train_index_text: 'Индекс поезда в текстовом формате',
    main_group: 'Главная группа',
    load_status: 'Гружёность',
    cargo_weight_t: 'Вес груза, т.',
    customs_entry_at: 'Дата входа в таможенный союз',
    shipper_name: 'Название грузоотправителя',
    consignee_name: 'Название грузополучателя',
    delivery_deadline_violation: 'Нарушение срока доставки',
    current_repair_type: 'Вид текущего ремонта',
    cargo_name: 'Название груза',
    wagon_capacity_t: 'Грузоподъёмность вагона, т.',
    next_repair_at: 'Дата следующего ремонта',
    wagon_model: 'Модель вагона',
    owner: 'Собственник',
    platform_owner: 'Собственник платформы',
    containers_owners: 'Собственники контейнеров в вагоне',
    created_at: 'Создано',
    updated_at: 'Обновлено'
}

// Порядок колонок (всё, как просил)
const ORDER: (keyof DislocationRow)[] = [
    'id',
    'container',
    'wagon_number','wagon_type','status','comment','invoice_number','idle_days',
    'departed_at',
    'origin_country','origin_station','origin_station_code',
    'last_op_country','last_op_station','last_op_station_code','last_operation','last_operation_at',
    'dest_country','dest_station','dest_station_code','dest_arrival_actual_at','dest_distance_km',
    'cargo','train_index','train_index_text','main_group','load_status','cargo_weight_t',
    'customs_entry_at','shipper_name','consignee_name','delivery_deadline_violation','current_repair_type',
    'cargo_name','wagon_capacity_t','next_repair_at','wagon_model','owner','platform_owner','containers_owners',
    'created_at','updated_at'
]

const DATE_KEYS = new Set<keyof DislocationRow>([
    'departed_at','last_operation_at','dest_arrival_actual_at','customs_entry_at','next_repair_at','created_at','updated_at'
])

function formatValue(key: keyof DislocationRow, v: unknown): string {
    if (v === null || v === undefined || v === '') return '—'
    if (DATE_KEYS.has(key)) {
        const d = new Date(String(v))
        return d.toLocaleString('ru-RU', {
            timeZone: 'Asia/Almaty',
            year: 'numeric', month: '2-digit', day: '2-digit',
            hour: '2-digit', minute: '2-digit', second: '2-digit'
        })
    }
    return String(v)
}
</script>

<template>
    <Head title="Панель управления" />

    <AppLayout>
        <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
            <div class="p-6 space-y-4">
                <div class="text-xl font-semibold">
                    Дислокации (всего: {{ dislocations.length }})
                </div>

                <div class="rounded-lg border bg-card text-card-foreground shadow overflow-x-auto">
                    <Table class="min-w-max">
                        <TableCaption>Все элементы из props.dislocations</TableCaption>

                        <TableHeader>
                            <TableRow>
                                <TableHead v-for="key in ORDER" :key="key" class="whitespace-nowrap">
                                    {{ LABELS[key] }}
                                </TableHead>
                            </TableRow>
                        </TableHeader>

                        <TableBody>
                            <TableRow v-for="row in dislocations" :key="row.id">
                                <TableCell v-for="key in ORDER" :key="key" class="whitespace-nowrap align-top">
                                    {{ formatValue(key, (row as any)[key]) }}
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
