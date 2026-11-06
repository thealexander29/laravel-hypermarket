<template>
    <div class="w-3/4 mx-auto">
        <template v-if="carts.length === 0">
            <ClientCartEmptyComponent></ClientCartEmptyComponent>
        </template>
        <template v-else-if="order === null">
            <ClientOrderCreateBackComponent></ClientOrderCreateBackComponent>
            <div class="mb-4 text-xl">Оформление заказа</div>
            <ClientOrderCreateFormComponent :carts="carts"
                                            :user="user"
                                            :shipping_methods="shipping_methods"
                                            :payment_methods="payment_methods"
                                            @store-order="(newOrder) => setOrder(newOrder)"
            ></ClientOrderCreateFormComponent>
        </template>
        <template v-else>
            <ClientOrderCreateSuccessComponent :order="order"></ClientOrderCreateSuccessComponent>
        </template>
    </div>
</template>

<script>
import ClientCartEmptyComponent from "@/Components/Client/Cart/Empty.vue";
import ClientOrderCreateBackComponent from "@/Components/Client/Order/Create/Back.vue";
import ClientOrderCreateSuccessComponent from "@/Components/Client/Order/Create/Success.vue";
import ClientOrderCreateFormComponent from "@/Components/Client/Order/Create/Form.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'ClientOrderCreateComponent',
    components: {
        FormIndexComponent,
        ClientOrderCreateBackComponent,
        ClientOrderCreateFormComponent,
        ClientOrderCreateSuccessComponent,
        ClientCartEmptyComponent,
    },
    props: {
        carts: Array,
        user: Object,
        shipping_methods: Array,
        payment_methods: Array,
    },
    data() {
        return {
            order: null,
        }
    },
    methods: {
        setOrder(order) {
            this.order = order;
        }
    }
}
</script>

<style scoped>

</style>
