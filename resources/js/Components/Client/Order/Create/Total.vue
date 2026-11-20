<template>
    <div class="mb-4" v-if="shipping_method && shipping">
        <div class="mb-2 text-lg">Выбранный способ доставки:</div>
        <div>
            <div>{{ shipping_method.title }}, {{ shipping.name }}</div>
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
    <div class="mb-4" v-if="delivery">
        <div class="mb-2 text-lg">Информация о тарифе доставки:</div>
        <div>
            <div>Срок доставки: {{ getDeliveryTermText() }}</div>
            <div>Стоимость доставки: {{ getDeliveryCostText() }}</div>
        </div>
    </div>
    <div class="mb-4" v-if="payment_method">
        <div class="mb-2 text-lg">Выбранный способ оплаты:</div>
        <div>
            <div>{{ payment_method.title }}</div>
        </div>
    </div>
    <div class="mb-4 text-lg">
        Итоговая стоимость заказа: {{ total_sum }}
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreateTotalComponent',
    props: {
        shipping_method: Object,
        shipping: Object,
        delivery: Object,
        payment_method: Object,
        total_sum: Number,
    },
    methods: {
        getDeliveryTermText() {
            if (this.delivery.min === this.delivery.max) {
                return this.delivery.min === 0 ? 'Сегодня' : this.delivery.min + ' дн.';
            }
            return 'от ' + this.delivery.min + ' до ' + this.delivery.max + ' дн.';
        },
        getDeliveryCostText() {
            return this.delivery.cost === 0 ? 'Бесплатно' : this.delivery.cost;
        }
    }
}
</script>

<style scoped>

</style>
