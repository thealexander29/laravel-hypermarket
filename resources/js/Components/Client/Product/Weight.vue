<template>
    <div class="mb-4">
        <span>Вес: {{ product.weight }} г.</span>
    </div>
</template>

<script>
export default {
    name: 'ClientProductWeightComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
