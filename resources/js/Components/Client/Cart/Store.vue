<template>
    <a @click.prevent="storeCart"
       href="#"
       class="block py-2 bg-indigo-800 border border-indigo-900 text-center text-white"
    >Купить</a>
</template>

<script>
export default {
    name: 'ClientCartStoreComponent',
    props: {
        routes: Object,
        product: Object,
    },
    emits: [
        'change-cart'
    ],
    methods: {
        storeCart() {
            axios.post(route(this.routes.carts.store), {
                product_id: this.product.id,
                quantity: 1,
            })
            .then(result => {
                console.log(result);
                this.$page.props.auth.user = result.data.data.user;
                this.$emit('change-cart', result.data.data.cart);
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
