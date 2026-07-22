<template>
    <div class="mb-4 pb-4 border-b border-gray-200">
        <h3 class="text-lg mb-2">Описание</h3>
        <p>{{ product.content }}</p>
    </div>
</template>

<script>
export default {
    name: 'ClientProductContentComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
