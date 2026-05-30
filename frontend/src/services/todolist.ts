import type { Task } from "@/interfaces/taks";
import api from "./api";

const todolist = {
    getTasks: async function(): Promise<Task[]> {
        try {
            const response = await api.get('/');
            let tasks: Task[] = response.data;
            return tasks;
        } catch (error) {
            console.error("Erro ao buscar tarefas:", error);
            return [];
        }
    }
}

export default todolist;