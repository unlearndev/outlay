<script setup lang="ts">
import { Receipt } from '@lucide/vue';
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <Receipt :class="className" v-bind="$attrs" />
</template>
