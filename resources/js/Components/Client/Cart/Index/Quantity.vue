<template>
    <div class="flex justify-center">
        <div @click.prevent="minusQuantity"
             class="inline-block px-4 py-2 bg-indigo-800 border border-indigo-900 text-white cursor-pointer"
        >
            <span>-</span>
        </div>
        <input v-model="cartModel.quantity"
               class="p-2 border border-gray-200 w-1/4"
               type="number"
               disabled
               min="1"
               :max="product.quantity"
        >
        <div @click.prevent="plusQuantity"
             class="inline-block px-4 py-2 bg-indigo-800 border border-indigo-900 text-white cursor-pointer"
        >
            <span>+</span>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientCartIndexQuantityComponent',
    props: {
        value: Number,
        routes: Object,
        cart: Object,
        product: Object,
    },
    emits: [
        'change-cart'
    ],
    data() {
        return {
            cartModel: this.cart,
        }
    },
    methods: {
        minusQuantity() {
            if (this.cartModel.quantity <= 1) {
                return;
            }
            --this.cartModel.quantity;
            this.updateCart();
        },
        plusQuantity() {
            if (this.cartModel.quantity >= this.product.quantity) {
                return;
            }
            ++this.cartModel.quantity;
            this.updateCart();
        },
        updateCart() {
            axios.patch(route(this.routes.carts.update, this.cartModel.id), {
                quantity: this.cartModel.quantity,
            })
            .then(result => {
                console.log(result);
                this.cartModel = result.data.data;
                this.$page.props.auth.user.carts_total_sum = this.cartModel.carts_total_sum;
                this.$emit('change-cart', this.cartModel);
            })
            .catch(error => {
                console.log(error.response);
            });
        }
    }
}
</script>

<style scoped>

</style>
