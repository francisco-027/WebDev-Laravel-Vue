<template>
  <Layout>
    <div class="image-hero">
      <img class="d-block mx-auto" src="/img/image-hero.png" width="20%" alt="">
    </div>
    <div class="text-center">
      <h2>Welcome to My Sample Laravel + Vue Website</h2>
      <p>This is your home page. Customize this however you want!</p>
    </div>
  </Layout>
</template>

<script lang="ts" setup>
import Layout from '../layouts/Layout.vue'
</script>

<style scoped>
h2 {
  font-size: 28px;
  margin-bottom: 10px;
  color: #383838;
}

p {
  font-size: 16px;
  color: #383838;
}
</style>
