<template>
  <div>
    <Toast />
    <Title title="Actualizar Categoria"></Title>
    <!-- <p>{{ data }}</p> -->
    <form @submit.prevent="submit"></form>
    <div class="row p-8">
      <div class="p-3">
        <CustomInput
          v-model="form.title"
          label="Título"
          :invalid="errorField('title')"
          required
        />
      </div>
      <div class="p-3">
        <CustomInput
          v-model="form.slug"
          label="Slug"
          :invalid="errorField('slug')"
          required
        />
      </div>

      <div class="button-container">
        <Button label="Actualizar" class="button" @click="submit" />
      </div>
    </div>
  </div>
</template>

<script setup>
import CustomInput from "@/Components/CustomInput.vue";
import Title from "@/Components/Title.vue";
import { useForm } from "@inertiajs/vue3";
import Button from "primevue/button";
import Toast from "primevue/toast";
import { useToast } from "primevue/usetoast";

const toast = useToast();
const props = defineProps({
  data: Object,
});

const form = useForm({
  title: props.data.title || "",
  slug: props.data.slug || "",
});

function errorField(key) {
  return form.errors[key] ?? null;
}

function submit() {
  form.put(`/update-category/${props.data.id}`, {
    onSuccess: () => {
      toast.add({
        severity: "success",
        summary: "Éxito",
        detail: "Categoría actualizada correctamente.",
        life: 3000,
      });
      console.log("✅ Se actualizó correctamente");
    },
    onError: (errors) => {
      toast.add({
        severity: "error",
        summary: "Error",
        detail: "No se pudo actualizar la categoría.",
        life: 3000,
      });
      console.log("❌ Error al actualizar:", errors);
    },
  });
}
</script>
<style>
.button-container {
  display: flex;
  justify-content: center;
  align-items: center;
}

.button {
  border-radius: 20px;
}
</style>
