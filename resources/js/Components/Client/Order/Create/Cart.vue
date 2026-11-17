<template>
    <div class="mb-4">
        <div class="mb-4 text-lg">
            Состав заказа:
        </div>
        <div v-for="cart in carts" class="flex gap-4 mb-4 items-center">
            <div>
                <img class="w-12 mx-auto" :src="cart.product_image_url" :alt="cart.product_title">
            </div>
            <div>
                {{ cart.product_title }} ({{ cart.quantity }} шт.) - {{ cart.total_sum }}
            </div>
        </div>
        <div>
            Итоговый вес корзины: {{ this.$page.props.auth.user.carts_total_weight }} гр.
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
