<script setup lang="ts">
import Header from './Header.vue';

</script>

<template>
    <div class="w-full h-full flex flex-col">
        <Header/>
        <slot></slot>
    </div>
</template>