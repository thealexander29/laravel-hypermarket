<template>
    <div>
        <template v-if="cart.id">
            <ClientCartUpdateComponent :routes="routes"
                                       :cart="cart"
                                       :product="product"
                                       @change-cart="(updatedCart) => setCart(updatedCart)"
            ></ClientCartUpdateComponent>
        </template>
        <template v-else-if="product.quantity > 0">
            <ClientCartStoreComponent :routes="routes"
                                      :product="product"
                                      @change-cart="(createdCart) => setCart(createdCart)"
            ></ClientCartStoreComponent>
        </template>
        <template v-else>
            <ClientCartNotAvailableComponent></ClientCartNotAvailableComponent>
        </template>
    </div>
</template>

<script>
import ClientCartNotAvailableComponent from "@/Components/Client/Cart/NotAvailable.vue";
import ClientCartStoreComponent from "@/Components/Client/Cart/Store.vue";
import ClientCartUpdateComponent from "@/Components/Client/Cart/Update.vue";

export default {
    name: 'ClientCartStoreOrUpdateComponent',
    components: {
        ClientCartNotAvailableComponent,
        ClientCartStoreComponent,
        ClientCartUpdateComponent,
    },
    props: {
        routes: Object,
        product: Object,
    },
    data() {
        return {
            cart: {
                id: this.product.cart?.id ?? null,
                product_id: this.product.id,
                quantity: this.product.cart?.quantity ?? 1,
            },
        }
    },
    methods: {
        setCart(cart) {
            this.cart = cart;
        }
    }
}
</script>

<style scoped>

</style>
