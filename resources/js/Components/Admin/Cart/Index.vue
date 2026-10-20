<template>
    <div class="p-4">
        <div class="mb-4">Товары в корзине</div>
        <div v-for="cart in carts" class="flex items-center mb-2">
            <div class="mr-2"
                 :data-cart-id="cart.id"
                 :class="getColorClass(cart)"
            >
                {{ cart.title }} (арт. {{ cart.article }}) {{ cart.quantity }} шт. - {{ cart.total_sum }} [{{ cart.status_title }}]
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AdminCartIndexComponent',
    props: {
        carts: Array,
    },
    methods: {
        getColorClass(cart) {
            return cart.is_reserved ? 'text-green-600' : 'text-red-600';
        }
    }
}
</script>

<style scoped>

</style>
