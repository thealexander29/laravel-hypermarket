<template>
    {{ value }}
</template>

<script>
export default {
    name: 'ClientCartIndexTextComponent',
    props: {
        value: String|Number,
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
