<template>
    <div class="mb-4">
        <div class="mb-4 text-lg">
            Способ оплаты:
        </div>
        <div class="mb-4 grid grid-cols-2 gap-4">
            <div v-for="payment in payment_methods"
                 @click.prevent="setPayment(payment)"
                 class="border border-indigo-400 p-2 cursor-pointer text-sm"
                 :class="payment.id === paymentModel?.id ? 'bg-indigo-200' : ''"
            >
                <div>{{ payment.title }}</div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreatePaymentComponent',
    props: {
        payment_methods: Array,
        payment: Object,
    },
    emits: [
        'change-payment'
    ],
    data() {
        return {
            paymentModel: this.payment,
        }
    },
    methods: {
        setPayment(payment) {
            this.paymentModel = payment;
            this.$emit('change-payment', this.paymentModel);
        }
    }
}
</script>

<style scoped>

</style>
