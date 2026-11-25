<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PendingInvitationsModal from '@/components/PendingInvitationsModal.vue';
import { dashboard } from '@/routes';
import type { DashboardInvitation, SpendingSummary, Team } from '@/types';

defineProps<{
    pendingInvitations?: DashboardInvitation[];
    summary: SpendingSummary;
}>();

defineOptions({
    layout: (props: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: props.currentTeam
                    ? dashboard(props.currentTeam.slug)
                    : '/',
            },
        ],
    }),
});
</script>

<template>
    <Head title="Dashboard" />

    <PendingInvitationsModal
        v-if="pendingInvitations && pendingInvitations.length > 0"
        :invitations="pendingInvitations"
    />

    <div class="flex h-full flex-1 flex-col gap-4 p-4">
        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-xl border p-5" data-test="approved-this-month">
                <div class="text-sm text-muted-foreground">
                    Approved this month
                </div>
                <div class="mt-2 text-3xl font-semibold tabular-nums">
                    {{ summary.approvedThisMonth }}
                </div>
                <div class="mt-1 text-sm text-muted-foreground">
                    {{ summary.approvedCount }} claims
                </div>
            </div>
            <div class="rounded-xl border p-5" data-test="awaiting-approval">
                <div class="text-sm text-muted-foreground">
                    Awaiting approval
                </div>
                <div class="mt-2 text-3xl font-semibold tabular-nums">
                    {{ summary.awaitingApproval }}
                </div>
                <div class="mt-1 text-sm text-muted-foreground">claims</div>
            </div>
            <div class="rounded-xl border p-5">
                <div class="text-sm text-muted-foreground">
                    By category this month
                </div>
                <ul class="mt-2 space-y-1 text-sm">
                    <li
                        v-for="row in summary.byCategory"
                        :key="row.category"
                        class="flex justify-between"
                    >
                        <span>{{ row.category }}</span>
                        <span class="tabular-nums">{{ row.amount }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
