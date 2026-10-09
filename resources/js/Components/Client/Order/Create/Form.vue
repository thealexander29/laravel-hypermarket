<template>
    <div>
        <ClientOrderCreateCartComponent :carts="cartsModel"></ClientOrderCreateCartComponent>
        <ClientOrderCreateTotalComponent></ClientOrderCreateTotalComponent>
        <div class="text-right mb-4" v-if="errors[errorSubmitFieldName]">
            <ErrorIndexComponent :errors="errors[errorSubmitFieldName]"></ErrorIndexComponent>
        </div>
        <div class="flex justify-between">
            <ClientOrderCreateBackComponent></ClientOrderCreateBackComponent>
            <ClientOrderCreateSubmitComponent :routes="routes"
                                              @submit-form="storeOrder"
            ></ClientOrderCreateSubmitComponent>
        </div>
    </div>
</template>

<script>
import ClientOrderCreateBackComponent from "@/Components/Client/Order/Create/Back.vue";
import ClientOrderCreateCartComponent from "@/Components/Client/Order/Create/Cart.vue";
import ClientOrderCreateSubmitComponent from "@/Components/Client/Order/Create/Submit.vue";
import ClientOrderCreateTotalComponent from "@/Components/Client/Order/Create/Total.vue";
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'ClientOrderCreateFormComponent',
    components: {
        ClientOrderCreateBackComponent,
        ClientOrderCreateCartComponent,
        ClientOrderCreateSubmitComponent,
        ClientOrderCreateTotalComponent,
        ErrorIndexComponent,
    },
    props: {
        carts: Array,
        user: Object,
    },
    data() {
        return {
            routes: {
                carts: {
                    index: 'client.carts.index',
                },
                orders: {
                    store: 'client.orders.store',
                },
            },
            errors: {},
            errorSubmitFieldName: 'order',
            cartsModel: this.carts,
        }
    },
    methods: {
        storeOrder() {
            this.errors = {};
            axios.post(route(this.routes.orders.store))
            .then(result => {
                console.log(result);
                this.$page.props.auth.user = result.data.data.user;
                this.$emit('store-order', result.data.data.order);
            })
            .catch(error => {
                console.log(error.response);
                if (error.response?.data?.errors) {
                    this.errors = error.response.data.errors;
                }
                if (error.response?.data?.data?.carts) {
                    this.cartsModel = error.response.data.data.carts;
                }
                if (error.response?.data?.data?.user) {
                    this.$page.props.auth.user = error.response.data.data.user;
                }
            });
        }
    }
}
</script>

<style scoped>

</style>
