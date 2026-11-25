<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Receipt } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { login, register } from '@/routes';

const accounts = [
    { email: 'priya@northwind.test', role: 'Owner · Northwind Studio' },
    { email: 'tom@northwind.test', role: 'Admin · Northwind Studio' },
    { email: 'sam@northwind.test', role: 'Member · Northwind Studio' },
    { email: 'jordan@acme.test', role: 'Owner · Acme Analytics' },
];
</script>

<template>
    <Head title="Expense claims for teams" />

    <div
        class="flex min-h-screen flex-col items-center justify-center gap-10 bg-background p-6 text-foreground"
    >
        <div class="flex flex-col items-center gap-4 text-center">
            <div
                class="flex size-12 items-center justify-center rounded-xl bg-primary text-primary-foreground"
            >
                <Receipt class="size-6" />
            </div>
            <h1 class="text-3xl font-semibold tracking-tight">Outlay</h1>
            <p class="max-w-sm text-muted-foreground">
                Expense claims for teams. Submit a claim, get it approved,
                export it for the accountant.
            </p>
            <div class="flex gap-2">
                <Button as-child>
                    <Link :href="login()">Log in</Link>
                </Button>
                <Button variant="outline" as-child>
                    <Link :href="register()">Register</Link>
                </Button>
            </div>
        </div>

        <div class="w-full max-w-sm rounded-xl border p-4 text-sm">
            <div class="mb-3 font-medium">Demo accounts</div>
            <ul class="space-y-2">
                <li
                    v-for="account in accounts"
                    :key="account.email"
                    class="flex justify-between gap-4"
                >
                    <span class="font-mono">{{ account.email }}</span>
                    <span class="text-muted-foreground">{{
                        account.role
                    }}</span>
                </li>
            </ul>
            <div class="mt-3 text-muted-foreground">
                Every password is <span class="font-mono">password</span>.
            </div>
        </div>
    </div>
</template>
