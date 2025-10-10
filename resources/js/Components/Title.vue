<template>
  <h1 class="title hr-border flex items-center justify-center">{{ title }}</h1>
</template>

<script setup>
const props = defineProps({
  title: {
    type: String,
    required: true,
  },
});
</script>
<style scoped>
.title {
  color: rgb(51, 46, 46);
  font-size: 30px;
  background-color: rgb(214, 207, 207, 0.5);
}
.hr-border {
  border-bottom: 2px solid black;
}
</style>
