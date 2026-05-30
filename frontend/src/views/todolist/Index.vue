<script setup lang="ts">
import AppLayout from "@/components/AppLayout.vue";
import Modal from "@/components/Modal.vue";
import PrimaryButton from "@/components/PrimaryButton.vue";
import type { Task } from "@/interfaces/taks";
import { create } from "axios";
import { onMounted, ref } from 'vue';

const tasks = ref<Task[]>([]);

onMounted(async () => {
  try {
      // tasks.value = await todolist.getTasks();
  } catch (error) {
      console.error("Falha ao carregar as tarefas no componente:", error);
  }
});

let createModalOpen = false;

function openCreateModal() {
  createModalOpen = true;
}

</script>
<template>
  	<AppLayout>
  	  	<div class="w-full h-full flex items-center justify-center">
  	  	  	<main>
  	  	  	  	<div class="flex flex-row justify-end">
  	  	  	  	  <PrimaryButton @click="openCreateModal">Adicionar Task</PrimaryButton>
  	  	  	  	</div>
  	  	  	  	<div>
  	  	  	  	  	<div></div>
  	  	  	  	  	<div>
  	  	  	  	  	  	<table>
  	  	  	  	  	  	  	<thead></thead>
  	  	  	  	  	  	  	<tbody>
  	  	  	  	  	  	  	  	<tr v-for="(task, index) in tasks" :key="index">
  	  	  	  	  	  	  	  	  <td>{{ task }}</td>
  	  	  	  	  	  	  	  	</tr>
  	  	  	  	  	  	  	</tbody>
  	  	  	  	  	  	</table>
  	  	  	  	  	</div>
  	  	  	  	</div>
  	  	  	</main>
  	  	</div>
	  
  	  	<Modal v-if="createModalOpen">
  	  	  	<h2></h2>
  	  	</Modal>
  	</AppLayout>
</template>