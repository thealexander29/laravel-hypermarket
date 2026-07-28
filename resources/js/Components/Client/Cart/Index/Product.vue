<template>
    {{ product.title }}
</template>

<script>
export default {
    name: 'ClientCartIndexProductComponent',
    props: {
        value: Object,
        routes: Object,
        cart: Object,
        product: Object,
    },
    emits: [
        'change-cart',
    ]
}
</script>

<style scoped>

</style>
