<template>
    <div>
        <div v-for="shipping_method in shipping_methods" class="mb-4">
            <div class="mb-2 text-lg">{{ shipping_method.title }}</div>
            <div class="grid grid-cols-4 gap-4">
                <div v-for="shipping in shipping_method.shippings"
                     @click.prevent="setShipping(shipping_method, shipping)"
                     class="border border-indigo-400 p-2 cursor-pointer text-sm"
                     :class="isSelectedShipping(shipping_method, shipping) ? 'bg-indigo-200' : ''"
                >
                    <div class="mb-1">{{ shipping.name }}</div>
                    <div>{{ shipping.address }}</div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientOrderCreateShippingComponent',
    props: {
        shipping_methods: Array,
        selected_shipping_method: Object,
        selected_shipping: Object,
    },
    emits: [
        'change-shipping'
    ],
    data() {
        return {
            shippingMethodModel: this.selected_shipping_method,
            shippingModel: this.selected_shipping,
        }
    },
    methods: {
        isSelectedShipping(shippingMethod, shipping) {
            return shippingMethod.id === this.shippingMethodModel?.id && shipping.uuid === this.shippingModel?.uuid;
        },
        setShipping(shippingMethod, shipping) {
            this.shippingMethodModel = shippingMethod;
            this.shippingModel = shipping;
            this.$emit('change-shipping', this.shippingMethodModel, this.shippingModel);
        }
    }
}
</script>

<style scoped>

</style>
