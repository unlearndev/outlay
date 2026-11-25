<script setup lang="ts">
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import type { ExpenseStatus } from '@/types';

const props = defineProps<{
    status: ExpenseStatus;
}>();

const variant = computed(() => {
    switch (props.status) {
        case 'approved':
            return 'default';
        case 'rejected':
            return 'destructive';
        default:
            return 'secondary';
    }
});
</script>

<template>
    <Badge :variant="variant" class="capitalize">{{ status }}</Badge>
</template>
