<template>
    <div>
        <div>
            <div class="inline-block px-4 py-2 bg-indigo-800 border border-indigo-900 text-white cursor-pointer">
                <span>-</span>
            </div>
            <input class="p-2 border border-gray-200"
                   type="number"
                   value="1"
                   disabled
                   min="1"
                   :max="product.quantity"
            >
            <div class="inline-block px-4 py-2 bg-indigo-800 border border-indigo-900 text-white cursor-pointer">
                <span>+</span>
            </div>
        </div>
        <a @click.prevent="storeCart"
           href="#"
           class="inline-block px-3 py-2 bg-indigo-800 border border-indigo-900 text-white"
        >Купить</a>
    </div>
</template>

<script>
export default {
    name: 'ClientProductAddToCartComponent',
    props: {
        routes: Object,
        product: Object,
    },
    data() {
        return {
            cart: {
                product_id: this.product.id,
                quantity: 1,
            }
        }
    },
    methods: {
        storeCart() {
            axios.post(route(this.routes.carts.store), this.cart)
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
