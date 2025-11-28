<script setup lang="ts">
import { ref, watch, defineProps, defineEmits, reactive, toRaw } from 'vue';

import { router, Link } from '@inertiajs/vue3';
import Button from '@/components/ui/button/Button.vue';

interface Column {
    key: string;
    label: string;
    sortable?: boolean;
}

const props = defineProps<{
    columns: Column[];
    rows: any[];
    pagination: any; // Laravel pagination
    searchValue?: string;
    searchPlaceholder?: string;
    searchDebounce?: number;
    baseUrl: string; // URL endpoint untuk request Inertia
    customFilters?: Record<string, any>;
}>();

const emit = defineEmits<{
    (e: 'delete', id: number): void
}>();

// Search
const searchQuery = ref(props.searchValue || '');
// const customFilters = ref<{ [key: string]: any }>({});

let searchTimeout: number;

watch(searchQuery, (val) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        performSearch();
    }, props.searchDebounce || 500);
});
// watch(customFilters, () => {
//   performSearch();
// }, { deep: true });

function performSearch() {
  router.get(props.baseUrl, { 
    search: searchQuery.value,
    sort_by: sortBy.value,
    sort_order: sortOrder.value,
     ...toRaw(props.customFilters || {}),
  }, { preserveState: true, replace: true });
}

function onEnterKey(event: KeyboardEvent) {
    if (event.key === 'Enter') performSearch();
}

// Sorting
const sortBy = ref('');
const sortOrder = ref<'asc' | 'desc'>('asc');

function sort(columnKey: string) {
    if (sortBy.value === columnKey) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortBy.value = columnKey;
        sortOrder.value = 'asc';
    }
    performSearch(); 
}

// Row actions
function handleDelete(id: number) {
    emit('delete', id);
}
</script>

<template>
    <div class="space-y-4">

        <!-- Search -->
        <div class="flex gap-2 items-center">
            <input type="text" v-model="searchQuery" @keyup="onEnterKey" :placeholder="searchPlaceholder || 'Cari...'"
            class="border rounded px-3 py-1 dark:bg-neutral-800 dark:border-neutral-600" />
            <Button class="bg-primary text-white" @click="performSearch">Cari</Button>
            <slot name="filters"></slot> <!-- Slot untuk custom filter -->
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border">
            <table class="w-full">
                <thead class="bg-neutral-100 dark:bg-neutral-800">
                    <tr>
                        <th class="p-3">#</th>
                        <th v-for="col in props.columns" :key="col.key" class="p-3 cursor-pointer"
                            @click="col.sortable && sort(col.key)">
                            {{ col.label }}
                            <span v-if="sortBy === col.key">
                                {{ sortOrder === 'asc' ? '↑' : '↓' }}
                            </span>
                        </th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(row, index) in props.rows" :key="row.id"
                        class="border-t border-sidebar-border/50 dark:border-neutral-700">
                        <td class="p-3">{{ index + 1 + ((props.pagination?.current_page || 1) - 1) *
                            (props.pagination?.per_page || 10) }}</td>
                        <td v-for="col in props.columns" :key="col.key" class="p-3">{{ row[col.key] }}</td>
                        <td class="p-3 text-right">
                            <slot name="actions" :row="row">
                                <Link :href="`/post/${row.id}/edit`">
                                <Button size="sm" variant="outline">Edit</Button>
                                </Link>
                                <Button size="sm" variant="destructive" @click="handleDelete(row.id)">Hapus</Button>
                            </slot>
                        </td>
                    </tr>
                    <tr v-if="!props.rows.length">
                        <td :colspan="props.columns.length + 2" class="p-3 text-center">Tidak ada data</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-between items-center mt-2">
            <div class="text-sm text-gray-500 dark:text-gray-400">
                Menampilkan {{ props.pagination?.from || 0 }} - {{ props.pagination?.to || 0 }} dari {{
                    props.pagination?.total || 0 }} data
            </div>
            <div class="flex gap-1">
                <Link :href="props.pagination?.first_page_url ?? '#'" class="px-3 py-1 border rounded text-sm"
                    :class="{ 'opacity-50 pointer-events-none': !props.pagination?.first_page_url }">First</Link>
                <Link :href="props.pagination?.prev_page_url ?? '#'" class="px-3 py-1 border rounded text-sm"
                    :class="{ 'opacity-50 pointer-events-none': !props.pagination?.prev_page_url }">Prev</Link>
                <Link :href="props.pagination?.next_page_url ?? '#'" class="px-3 py-1 border rounded text-sm"
                    :class="{ 'opacity-50 pointer-events-none': !props.pagination?.next_page_url }">Next</Link>
                <Link :href="props.pagination?.last_page_url ?? '#'" class="px-3 py-1 border rounded text-sm"
                    :class="{ 'opacity-50 pointer-events-none': !props.pagination?.last_page_url }">Last</Link>
            </div>
        </div>

    </div>
</template>
