<script setup lang="ts">
import { Download } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import { exportMethod } from '@/routes/expenses';

const props = defineProps<{
    teamSlug: string;
}>();
</script>

<template>
    <Button variant="outline" as-child>
        <a :href="exportMethod(props.teamSlug).url" data-test="export-button">
            <Download /> Export this month
        </a>
    </Button>
</template>
