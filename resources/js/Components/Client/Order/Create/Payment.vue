<template>
    <div class="mb-4 grid grid-cols-2 gap-4">
        <div v-for="payment_method in payment_methods"
             @click.prevent="setPaymentMethod(payment_method)"
             class="border border-indigo-400 p-2 cursor-pointer text-sm"
             :class="isSelectedPaymentMethod(payment_method) ? 'bg-indigo-200' : ''"
        >
            <div>{{ payment_method.title }}</div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreatePaymentComponent',
    props: {
        payment_methods: Array,
        selected_payment_method: Object,
    },
    emits: [
        'change-payment-method'
    ],
    data() {
        return {
            paymentMethodModel: this.selected_payment_method,
        }
    },
    methods: {
        isSelectedPaymentMethod(paymentMethod) {
            return paymentMethod.id === this.paymentMethodModel?.id;
        },
        setPaymentMethod(paymentMethod) {
            this.paymentMethodModel = paymentMethod;
            this.$emit('change-payment-method', this.paymentMethodModel);
        }
    }
}
</script>

<style scoped>

</style>
