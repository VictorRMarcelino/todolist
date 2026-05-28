<script setup lang="ts">
import index from '@/services/todolist';
import type { Task } from "@/interfaces/taks";
import { onMounted, ref } from 'vue';

const tasks = ref<Task[]>([]);

onMounted(async () => {
  try {
      tasks.value = await index.getTasks();
  } catch (error) {
      console.error("Falha ao carregar as tarefas no componente:", error);
  }
});

</script>
<template>
  <div v-for="(task, index) in tasks" :key="index">
      <h2>{{task}}</h2>
  </div>
</template>