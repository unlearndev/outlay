<script setup lang="ts">
import { Form, Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import ExpenseController from '@/actions/App/Http/Controllers/Expenses/ExpenseController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { create, index } from '@/routes/expenses';
import type { CategoryOption, Team } from '@/types';

defineProps<{
    categories: CategoryOption[];
}>();

defineOptions({
    layout: (props: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Expenses',
                href: props.currentTeam ? index(props.currentTeam.slug) : '/',
            },
            {
                title: 'New expense',
                href: props.currentTeam ? create(props.currentTeam.slug) : '/',
            },
        ],
    }),
});

const page = usePage();
const teamSlug = computed(() => page.props.currentTeam?.slug ?? '');
const today = new Date().toISOString().slice(0, 10);
</script>

<template>
    <Head title="New expense" />

    <div class="flex max-w-xl flex-col gap-6 p-4">
        <Heading
            variant="small"
            title="New expense"
            description="Submit a claim for approval"
        />

        <Form
            v-bind="ExpenseController.store.form(teamSlug)"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="merchant">Merchant</Label>
                <Input id="merchant" name="merchant" required />
                <InputError :message="errors.merchant" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Description</Label>
                <Input id="description" name="description" />
                <InputError :message="errors.description" />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="grid gap-2">
                    <Label for="category">Category</Label>
                    <select
                        id="category"
                        name="category"
                        class="h-9 rounded-md border border-input bg-transparent px-3 text-sm"
                        required
                    >
                        <option
                            v-for="category in categories"
                            :key="category.value"
                            :value="category.value"
                        >
                            {{ category.label }}
                        </option>
                    </select>
                    <InputError :message="errors.category" />
                </div>

                <div class="grid gap-2">
                    <Label for="amount">Amount (£)</Label>
                    <Input
                        id="amount"
                        name="amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        required
                    />
                    <InputError :message="errors.amount" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="spent_on">Date</Label>
                <Input
                    id="spent_on"
                    name="spent_on"
                    type="date"
                    :max="today"
                    :default-value="today"
                    required
                />
                <InputError :message="errors.spent_on" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing">Submit expense</Button>
                <Link
                    :href="index(teamSlug)"
                    class="text-sm text-muted-foreground"
                >
                    Cancel
                </Link>
            </div>
        </Form>
    </div>
</template>
