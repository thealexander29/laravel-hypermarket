<template>
    <div class="p-4">
        <div class="mb-4">Товары в корзине</div>
        <div v-for="cart in carts" class="flex items-center mb-2">
            <div class="mr-2"
                 :data-cart-id="cart.id"
            >
                {{ cart.title }} (арт. {{ cart.article }}) {{ cart.quantity }} шт. - {{ cart.total_sum }}
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AdminCartIndexComponent',
    props: {
        carts: Array,
    }
}
</script>

<style scoped>

</style>
