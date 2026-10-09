<template>
    <div class="mb-4">
        <div class="mb-2">
            Состав заказа:
        </div>
        <div v-for="cart in carts" class="mb-2">
            {{ cart.product_title }} ({{ cart.quantity }} шт.) - {{ cart.total_sum }}
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreateCartComponent',
    props: {
        carts: Array,
    }
}
</script>

<style scoped>

</style>
