<template>
  <Title title="Categorias" />
  <Toast />

  <div class="button-container">
    <Button class="createButton" @click="createCategory()">Crear</Button>
  </div>

  <!-- 🔽 Fila superior con selector de filas -->
  <div class="top-bar">
    <div class="rows-selector">
      <label>Mostrar por página:</label>
      <select v-model="rows">
        <option value="5">5</option>
        <option value="10">10</option>
        <option value="15">15</option>
      </select>
    </div>
  </div>

  <div class="p-5">
    <DataTable :value="data.data" paginator :rows="rows" class="mt-4 custom-table">
      <Column field="id" header="ID" />
      <Column field="title" header="Title" />
      <Column field="slug" header="Slug" />
      <Column header="Editar">
        <template #body="slotProps">
          <Button
            icon="pi pi-pencil"
            class="p-button-rounded p-button-warning"
            @click="editCategory(slotProps.data.id)"
          />
        </template>
      </Column>
      <Column header="Eliminar">
        <template #body="slotProps">
          <Button
            icon="pi pi-trash"
            class="p-button-rounded deleteButton"
            @click="deleteCategory(slotProps.data.id)"
          />
        </template>
      </Column>
    </DataTable>
  </div>
</template>

<script setup>
import Title from "@/Components/Title.vue";
import { router } from "@inertiajs/vue3";
import Button from "primevue/button";
import { ref } from "vue";
import { useToast } from "primevue/usetoast";

const toast = useToast();

const props = defineProps({
  data: Object,
});

const rows = ref(5);
const editCategory = (id) => {
  router.get(`/update-category/${id}`);
};

const createCategory = () => {
  router.get("/category-create");
};

const deleteCategory = (id) => {
  if (confirm("¿Seguro que deseas eliminar esta categoría?")) {
    router.delete(`/delete-category/${id}`, {
      onSuccess: () => {
        try {
          // Lógica para eliminar la categoría
          toast.add({
            severity: "success",
            summary: "Eliminado",
            detail: "Categoría eliminada correctamente",
            life: 3000,
          });
        } catch (error) {
          toast.add({
            severity: "error",
            summary: "Error",
            detail: "No se pudo eliminar la categoría",
            life: 3000,
          });
        }
      },
    });
  }
};
</script>

<style scoped>
.button-container {
  display: flex;
  justify-content: flex-end;
  margin: 10px 20px;
}

.createButton {
  padding: 10px 20px;
  border-radius: 15px;
}

.top-bar {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  margin-left: 20px;
  margin-bottom: 10px;
}

.rows-selector label {
  margin-right: 5px;
  color: black;
  font-weight: bold;
  font-size: 18px;
}

.rows-selector select {
  padding: 4px 8px;
  border-radius: 5px;
  margin-right: 2px;
  min-width: 70px;
  padding-right: 10px;
}

/* ✅ Estilos internos del DataTable con :deep() */
:deep(.custom-table .p-datatable-table) {
  border-collapse: separate !important;
  border-spacing: 4px !important;
}

:deep(.custom-table .p-datatable-tbody > tr > td) {
  border: 2px solid #007bff !important;
  border-radius: 6px !important;
  background-color: #f0f8ff !important;
  padding: 10px !important;
}

:deep(.custom-table .p-datatable-thead > tr > th) {
  background-color: #007bff !important;
  color: white !important;
  font-weight: bold !important;
  text-align: center !important;
  border: 2px solid #007bff !important;
}

:deep(.p-paginator-page) {
  color: white !important;
  background-color: rgb(82, 186, 82);
  margin-right: 5px;
  border-radius: 20px;
}

:deep(.p-highlight) {
  background-color: #007bff !important;
  color: white !important;
}
.deleteButton {
  background-color: red !important;
}
</style>
