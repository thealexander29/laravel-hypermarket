<template>
    <div class="mb-4">
        <span :class="[
            'mr-4',
            product.old_price ? 'text-red-600' : ''
        ]">{{ product.price }}</span>
        <span v-if="product.old_price"
              class="line-through"
        >{{ product.old_price }}</span>
    </div>
</template>

<script>
export default {
    name: 'ClientProductPriceComponent',
    props: {
        product: Object,
    }
}
</script>

<style scoped>

</style>
