<template>
    <div class="mb-4">
        <p class="text-sm text-gray-700">{{ product.description }}</p>
    </div>
</template>

<script>
export default {
    name: 'ClientProductDescriptionComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
