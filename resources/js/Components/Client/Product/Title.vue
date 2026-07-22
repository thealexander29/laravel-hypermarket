<template>
    <div class="mb-4">
        <h3 class="text-lg">{{ product.title }}</h3>
    </div>
</template>

<script>
export default {
    name: 'ClientProductTitleComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
