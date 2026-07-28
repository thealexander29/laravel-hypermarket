<template>
    <img class="w-12 mx-auto" :src="value" :alt="value">
</template>

<script>
export default {
    name: 'ClientCartIndexImageComponent',
    props: {
        value: String,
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
