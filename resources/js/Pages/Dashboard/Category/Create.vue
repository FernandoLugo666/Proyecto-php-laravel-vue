<template>
  <Title title="Crear categoria" />

  <div class="row p-8">
    <form @submit.prevent="submit">
      <div class="p-3">
        <CustomInput
          v-model="form.title"
          label="Titulo:"
          :invalid="errorField('title')"
          required
        />
      </div>
      <div class="p-3">
        <CustomInput
          v-model="form.slug"
          label="Slug:"
          :invalid="errorField('slug')"
          required
        />
      </div>
      <div class="flex justify-center">
        <Button label="Crear" icon="pi pi-check" class="p-button" @click="submit" />
      </div>
    </form>
  </div>
</template>

<script setup>
import CustomInput from "@/Components/CustomInput.vue";
import { useForm } from "@inertiajs/vue3";
import Button from "primevue/button";
import FormSection from "@/Components/FormSection.vue";
import Title from "@/Components/Title.vue";

const form = useForm({
  title: "",
  slug: "",
});

// Función para enviar el formulario
function submit() {
  form.post("/crear", {
    onSuccess: () => {
      form.reset(); // limpia el formulario si fue exitoso
      console.log("Categoría creada con éxito");
    },
    onError: (errors) => {
      console.log("Errores de validación:", errors);
    },
  });
}

function errorField(key) {
  return form.errors[key] ?? null;
}
</script>
