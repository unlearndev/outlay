<script setup lang="ts">
import { Download } from '@lucide/vue';
import { computed, ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { exportMethod } from '@/routes/expenses';

const props = defineProps<{
    teamSlug: string;
}>();

const categories = [
    { value: '', label: 'All categories' },
    { value: 'travel', label: 'Travel' },
    { value: 'meals', label: 'Meals' },
    { value: 'software', label: 'Software' },
    { value: 'equipment', label: 'Equipment' },
    { value: 'other', label: 'Other' },
];

const from = ref('');
const to = ref('');
const category = ref('');

const period = computed(() =>
    from.value || to.value
        ? 'Chosen period'
        : new Date().toLocaleString('en-GB', {
              month: 'long',
              year: 'numeric',
          }),
);

function exportUrl(): string {
    const query: Record<string, string> = {};

    if (from.value) {
        query.from = from.value;
    }

    if (to.value) {
        query.to = to.value;
    }

    if (category.value) {
        query.category = category.value;
    }

    return exportMethod(props.teamSlug, { query }).url;
}
</script>

<template>
    <div class="flex flex-wrap items-center gap-2" data-test="export-form">
        <span class="text-sm text-muted-foreground">{{ period }}</span>
        <Input v-model="from" type="date" aria-label="From" class="w-auto" />
        <span class="text-sm text-muted-foreground">to</span>
        <Input v-model="to" type="date" aria-label="To" class="w-auto" />
        <select
            v-model="category"
            aria-label="Category"
            class="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
        >
            <option
                v-for="option in categories"
                :key="option.value"
                :value="option.value"
            >
                {{ option.label }}
            </option>
        </select>
        <Button variant="outline" as-child>
            <a :href="exportUrl()" data-test="export-button">
                <Download /> Export
            </a>
        </Button>
    </div>
</template>
