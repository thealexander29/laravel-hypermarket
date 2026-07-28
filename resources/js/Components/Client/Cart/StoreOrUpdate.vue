<template>
    <div>
        <div v-if="cartId" class="flex justify-center">
            <div @click.prevent="minusQuantity"
                 class="inline-block px-4 py-2 bg-indigo-800 border border-indigo-900 text-white cursor-pointer"
            >
                <span>-</span>
            </div>
            <input v-model="cart.quantity"
                   class="p-2 border border-gray-200 w-full"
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
        <a v-else
           @click.prevent="storeCart"
           href="#"
           class="block py-2 bg-indigo-800 border border-indigo-900 text-center text-white"
        >Купить</a>
    </div>
</template>

<script>
export default {
    name: 'ClientCartStoreOrUpdateComponent',
    props: {
        routes: Object,
        product: Object,
    },
    data() {
        return {
            cart: {
                product_id: this.product.id,
                quantity: 1,
            },
            cartId: null,
        }
    },
    methods: {
        storeCart() {
            axios.post(route(this.routes.carts.store), this.cart)
            .then(result => {
                console.log(result);
                this.cartId = result.data.data.id;
            })
            .catch(error => {
                console.log(error.response);
            });
        },
        minusQuantity() {
            if (this.cart.quantity <= 1) {
                return;
            }
            --this.cart.quantity;
            this.updateCart();
        },
        plusQuantity() {
            if (this.cart.quantity >= this.product.quantity) {
                return;
            }
            ++this.cart.quantity;
            this.updateCart();
        },
        updateCart() {
            if (this.cartId === null) {
                return;
            }
            axios.patch(route(this.routes.carts.update, this.cartId), {
                quantity: this.cart.quantity,
            })
            .then(result => {
                console.log(result);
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
