<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { Check, Plus, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import ExpenseStatusBadge from '@/components/expenses/ExpenseStatusBadge.vue';
import ExportButton from '@/components/expenses/ExportButton.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { approve, create, index, reject } from '@/routes/expenses';
import type { ExpenseRow, ExpenseStatus, Team } from '@/types';

const props = defineProps<{
    expenses: ExpenseRow[];
    filters: { search: string; status: ExpenseStatus | null };
    canExport: boolean;
}>();

defineOptions({
    layout: (props: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Expenses',
                href: props.currentTeam ? index(props.currentTeam.slug) : '/',
            },
        ],
    }),
});

const page = usePage();
const teamSlug = computed(() => page.props.currentTeam?.slug ?? '');

const search = ref(props.filters.search);
const status = ref<ExpenseStatus | ''>(props.filters.status ?? '');

const statuses: { value: ExpenseStatus | ''; label: string }[] = [
    { value: '', label: 'All statuses' },
    { value: 'submitted', label: 'Submitted' },
    { value: 'approved', label: 'Approved' },
    { value: 'rejected', label: 'Rejected' },
];

function applyFilters() {
    router.get(
        index(teamSlug.value).url,
        {
            search: search.value || undefined,
            status: status.value || undefined,
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
}

function review(expense: ExpenseRow, action: 'approve' | 'reject') {
    const route = action === 'approve' ? approve : reject;

    router.post(
        route({ current_team: teamSlug.value, expense: expense.id }).url,
        {},
        { preserveScroll: true },
    );
}
</script>

<template>
    <Head title="Expenses" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <Heading
                variant="small"
                title="Expenses"
                description="Claims submitted by your team"
            />

            <div class="flex items-center gap-2">
                <ExportButton v-if="canExport" :team-slug="teamSlug" />
                <Button as-child>
                    <Link :href="create(teamSlug)"> <Plus /> New expense </Link>
                </Button>
            </div>
        </div>

        <form
            class="flex flex-wrap items-center gap-2"
            @submit.prevent="applyFilters"
        >
            <Input
                v-model="search"
                name="search"
                placeholder="Search merchant or description"
                class="max-w-xs"
            />
            <select
                v-model="status"
                name="status"
                class="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                @change="applyFilters"
            >
                <option
                    v-for="option in statuses"
                    :key="option.value"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>
            <Button type="submit" variant="secondary">Search</Button>
        </form>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left text-muted-foreground">
                    <tr>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Merchant</th>
                        <th class="px-4 py-3 font-medium">Category</th>
                        <th class="px-4 py-3 font-medium">Submitted by</th>
                        <th class="px-4 py-3 text-right font-medium">Amount</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="expense in expenses"
                        :key="expense.id"
                        class="border-t"
                        data-test="expense-row"
                    >
                        <td class="px-4 py-3 whitespace-nowrap">
                            {{ expense.spentOn }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium">
                                {{ expense.merchant }}
                            </div>
                            <div
                                v-if="expense.description"
                                class="text-muted-foreground"
                            >
                                {{ expense.description }}
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ expense.category }}</td>
                        <td class="px-4 py-3">{{ expense.submittedBy }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">
                            {{ expense.amount }}
                        </td>
                        <td class="px-4 py-3">
                            <ExpenseStatusBadge :status="expense.status" />
                        </td>
                        <td class="px-4 py-3">
                            <div
                                v-if="expense.canReview"
                                class="flex justify-end gap-1"
                            >
                                <Button
                                    size="sm"
                                    variant="outline"
                                    @click="review(expense, 'approve')"
                                >
                                    <Check /> Approve
                                </Button>
                                <Button
                                    size="sm"
                                    variant="ghost"
                                    @click="review(expense, 'reject')"
                                >
                                    <X /> Reject
                                </Button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="expenses.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            No expenses yet.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
