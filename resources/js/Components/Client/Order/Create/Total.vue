<template>
    <div class="mb-4" v-if="shipping">
        <div class="mb-2 text-lg">Выбранный способ доставки:</div>
        <div>
            <div>{{ shipping.name }}</div>
            <div>
                {{ shipping.region }}, {{ shipping.city }}, {{ shipping.address }}
            </div>
            <div v-if="shipping.latitude && shipping.longitude">
                {{ shipping.latitude }}, {{ shipping.longitude }}
            </div>
            <a v-if="shipping.phone" :href="`tel:${shipping.phone}`">{{ shipping.phone }}</a>
            <div v-if="shipping.comment" class="text-sm text-gray-600">{{ shipping.comment }}</div>
        </div>
    </div>
    <div class="mb-4" v-if="payment">
        <div class="mb-2 text-lg">Выбранный способ оплаты:</div>
        <div>
            <div>{{ payment.title }}</div>
        </div>
    </div>
    <div class="mb-4 text-lg">
        Итоговая стоимость заказа: {{ this.$page.props.auth.user.carts_total_sum }}
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreateTotalComponent',
    props: {
        shipping: Object,
        payment: Object,
    }
}
</script>

<style scoped>

</style>
