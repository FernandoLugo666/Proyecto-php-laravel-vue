<template>
  <Title title="Categorias"></Title>
  <div class="button-container">
    <Button class="createButton" @click="createCategory()">Crear</Button>
  </div>
  <DataTable :value="categories" class="mt-4">
    <Column field="id" header="ID"></Column>
    <Column field="title" header="Tile"></Column>
    <Column field="slug" header="Slug"></Column>
    <Column header="Editar">
      <template #body="slotProps">
        <Button
          icon="pi pi-pencil"
          class="p-button-rounded p-button-warning"
          @click="editCategory(slotProps.data.id)"
        >
        </Button>
      </template>
    </Column>
  </DataTable>
</template>

<script setup>
import Title from "@/Components/Title.vue";
import { router } from "@inertiajs/vue3";
import Button from "primevue/button";

const props = defineProps({
  categories: Array,
});

//Función para redirigir al formulario para actualizar categoría
const editCategory = (id) => {
  console.log(slotProps.data);
  router.get(`/update-category/${id}`);
};
//Función para redirigir al formulario para crear categoría

const createCategory = () => {
  router.get("/category-create");
};
</script>

<style>
.button-container {
  display: flex;
  justify-content: flex-end;
  margin: 10px 20px;
}

.createButton {
  padding: 10px 20px;
  border-radius: 15px;
}
</style>
