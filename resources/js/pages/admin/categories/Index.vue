<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { Pencil, Plus, Tags, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PageHeader from '@/components/admin/PageHeader.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import adminCategories from '@/routes/admin/categories';
import type { Category } from '@/types';

const props = defineProps<{
    categories: Category[];
}>();

const isOpen = ref(false);
const editing = ref<Category | null>(null);

const form = useForm({
    name: '',
    description: '',
});

function openCreate(): void {
    editing.value = null;
    form.reset();
    form.clearErrors();
    isOpen.value = true;
}

function openEdit(category: Category): void {
    editing.value = category;
    form.name = category.name;
    form.description = category.description ?? '';
    form.clearErrors();
    isOpen.value = true;
}

function submit(): void {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            isOpen.value = false;
            editing.value = null;
            form.reset();
        },
    };

    if (editing.value) {
        form.patch(adminCategories.update.url(editing.value.id), options);
        return;
    }

    form.post(adminCategories.store.url(), options);
}

function destroy(category: Category): void {
    if (
        !window.confirm(
            `Hapus kategori "${category.name}"? Album dengan kategori ini tidak akan terhapus.`,
        )
    ) {
        return;
    }

    router.delete(adminCategories.destroy.url(category.id), {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Kelola Kategori" />

    <PageHeader
        title="Kategori"
        description="Kelompokkan album berdasarkan jenis kegiatan, misalnya upacara, ekstrakurikuler, atau wisuda."
    >
        <template #actions>
            <Button @click="openCreate">
                <Plus class="size-4" />
                Kategori Baru
            </Button>
        </template>
    </PageHeader>

    <div class="rounded-2xl border border-border bg-card shadow-sm">
        <div v-if="props.categories.length" class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead
                    class="border-b border-border bg-muted/40 text-xs text-muted-foreground uppercase"
                >
                    <tr>
                        <th class="px-4 py-3 font-semibold">Kategori</th>
                        <th class="px-4 py-3 font-semibold">Slug</th>
                        <th class="px-4 py-3 font-semibold">Album</th>
                        <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    <tr
                        v-for="category in categories"
                        :key="category.id"
                        class="hover:bg-muted/30"
                    >
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span
                                    class="inline-flex size-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700"
                                >
                                    <Tags class="size-4" />
                                </span>
                                <div>
                                    <p class="font-medium">
                                        {{ category.name }}
                                    </p>
                                    <p
                                        v-if="category.description"
                                        class="max-w-md truncate text-xs text-muted-foreground"
                                    >
                                        {{ category.description }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td
                            class="px-4 py-3 font-mono text-xs text-muted-foreground"
                        >
                            {{ category.slug }}
                        </td>
                        <td class="px-4 py-3">
                            {{ category.albums_count ?? 0 }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted-foreground hover:bg-muted hover:text-foreground"
                                    title="Edit kategori"
                                    @click="openEdit(category)"
                                >
                                    <Pencil class="size-4" />
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex size-8 items-center justify-center rounded-lg text-red-600 hover:bg-red-50"
                                    title="Hapus kategori"
                                    @click="destroy(category)"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-else class="py-16 text-center">
            <Tags class="mx-auto size-8 text-muted-foreground/60" />
            <p class="mt-3 font-semibold">Belum ada kategori</p>
            <p class="mt-1 text-sm text-muted-foreground">
                Tambahkan kategori agar album lebih mudah difilter.
            </p>
            <Button class="mt-4" @click="openCreate">
                <Plus class="size-4" />
                Kategori Baru
            </Button>
        </div>
    </div>

    <Dialog v-model:open="isOpen">
        <DialogContent class="sm:max-w-md">
            <form class="space-y-5" @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>{{
                        editing ? 'Edit Kategori' : 'Kategori Baru'
                    }}</DialogTitle>
                    <DialogDescription>
                        {{
                            editing
                                ? 'Perbarui nama atau deskripsi kategori.'
                                : 'Buat kategori untuk mengelompokkan album kegiatan.'
                        }}
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-2">
                    <Label for="name"
                        >Nama kategori
                        <span class="text-red-500">*</span></Label
                    >
                    <Input
                        id="name"
                        v-model="form.name"
                        maxlength="80"
                        placeholder="Contoh: Ekstrakurikuler"
                        required
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="grid gap-2">
                    <Label for="description">Deskripsi</Label>
                    <textarea
                        id="description"
                        v-model="form.description"
                        rows="3"
                        maxlength="500"
                        placeholder="Penjelasan singkat kategori (opsional)"
                        class="w-full rounded-md border border-input bg-background px-3 py-2 text-sm outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30"
                    />
                    <InputError :message="form.errors.description" />
                </div>

                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="outline"
                        @click="isOpen = false"
                    >
                        Batal
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Spinner v-if="form.processing" />
                        {{ editing ? 'Simpan' : 'Tambah' }}
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
