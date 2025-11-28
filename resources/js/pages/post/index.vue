<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import Button from '@/components/ui/button/Button.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { type BreadcrumbItem } from '@/types';
// import { ref, watch } from 'vue';
import { ref, watch, reactive } from 'vue';

import BaseTable from '@/components/custom/table/BaseTable.vue';
import {
  AlertDialog,
  AlertDialogAction,
  AlertDialogCancel,
  AlertDialogContent,
  AlertDialogDescription,
  AlertDialogFooter,
  AlertDialogHeader,
  AlertDialogTitle,
  AlertDialogTrigger,
} from '@/components/ui/alert-dialog'

const sortBy = ref('');        // kolom yang sedang di-sort
const sortOrder = ref<'asc' | 'desc'>('asc'); // arah sort

const props = defineProps({
  posts: {
    type: Object,
    default: () => ({
      data: [],
      current_page: 1,
      per_page: 10,
      from: 0,
      to: 0,
      total: 0,
      first_page_url: null,
      prev_page_url: null,
      next_page_url: null,
      last_page_url: null,
    })
  }
});

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Post', href: '/post' },
];

// base table
function deletePost(id: number) {
  if (confirm('Yakin ingin menghapus post ini?')) {
    router.delete(`/post/${id}`, { preserveState: true });
  }
}

const columns = [
  { key: 'title', label: 'Judul', sortable: true },
  { key: 'status', label: 'Status', sortable: true },
  { key: 'publish_date', label: 'Tanggal', sortable: true },
];
const customFilters = reactive({
  date_from: '',
  date_to: ''
});

// const customFilters = ref<{ date_from?: string, date_to?: string }>({});
function performSearch() {
  router.get('/post', {
    ...customFilters,
  }, { preserveState: true, replace: true });
}

</script>

<template>

  <Head title="Post Index" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="space-y-4 p-4">
      <BaseTable :columns="columns" :rows="props.posts.data" :pagination="props.posts" base-url="/post"
        :custom-filters="customFilters" @delete="deletePost">
        <template #filters>
          <AlertDialog>
            <AlertDialogTrigger as-child>
              <Button variant="outline">
                Filter
              </Button>
            </AlertDialogTrigger>
            <AlertDialogContent>
              <AlertDialogHeader>
                <AlertDialogTitle>Are you absolutely sure?</AlertDialogTitle>
                <input type="date" v-model="customFilters.date_from" />
                <input type="date" v-model="customFilters.date_to" />
              </AlertDialogHeader>
              <AlertDialogFooter>
                <AlertDialogCancel>Cancel</AlertDialogCancel>
                <!-- <AlertDialogAction @click="performSearch">Terapkan</AlertDialogAction> -->
              </AlertDialogFooter>
            </AlertDialogContent>
          </AlertDialog>
        </template>

        <template #actions="{ row }">
          <router-link :href="`/post/${row.id}/edit`">
            <Button size="sm" variant="outline">Edit</Button>
          </router-link>
          <Button size="sm" variant="destructive" @click="deletePost(row.id)">Hapus</Button>
        </template>
      </BaseTable>
    </div>
  </AppLayout>

</template>