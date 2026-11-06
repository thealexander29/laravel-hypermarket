<template>
    <div class="mb-4">
        <div class="mb-4 text-lg">
            Способ доставки:
        </div>
        <div v-for="shipping_method in shipping_methods" class="mb-4">
            <div class="mb-2 text-lg">{{ shipping_method.title }}</div>
            <div class="grid grid-cols-4 gap-4">
                <div v-for="shipping in shipping_method.shippings"
                     @click.prevent="setShipping(shipping)"
                     class="border border-indigo-400 p-2 cursor-pointer text-sm"
                     :class="shipping.uuid === shippingModel?.uuid ? 'bg-indigo-200' : ''"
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
        shipping: Object,
    },
    emits: [
        'change-shipping'
    ],
    data() {
        return {
            shippingModel: this.shipping,
        }
    },
    methods: {
        setShipping(shipping) {
            this.shippingModel = shipping;
            this.$emit('change-shipping', this.shippingModel);
        }
    }
}
</script>

<style scoped>

</style>
