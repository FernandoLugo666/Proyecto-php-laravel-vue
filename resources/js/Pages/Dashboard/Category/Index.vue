<template>
  <Title title="Index"></Title>

  <DataTable :value="categories" class="mt-4">
    <Column field="id" header="ID"></Column>
    <Column field="title" header="Tile"></Column>
    <Column field="slug" header="Slug"></Column>
  </DataTable>
</template>

<script setup>
import Title from "@/Components/Title.vue";

const props = defineProps({
  categories: Array,
});
</script>
