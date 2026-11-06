<template>
    <div>
        <ClientOrderCreateCartComponent :carts="cartsModel"></ClientOrderCreateCartComponent>
        <ClientOrderCreateShippingComponent :shipping_methods="shipping_methods"
                                            @change-shipping="(newShipping) => setShipping(newShipping)"
        ></ClientOrderCreateShippingComponent>
        <ClientOrderCreatePaymentComponent :payment_methods="payment_methods"
                                           @change-payment="(newPayment) => setPayment(newPayment)"
        ></ClientOrderCreatePaymentComponent>
        <ClientOrderCreateTotalComponent :shipping="shipping"
                                         :payment="payment"
        ></ClientOrderCreateTotalComponent>
        <div class="text-right mb-4" v-if="errors[errorSubmitFieldName]">
            <ErrorIndexComponent :errors="errors[errorSubmitFieldName]"></ErrorIndexComponent>
        </div>
        <div class="flex justify-between">
            <template v-if="shipping && payment">
                <ClientOrderCreateSubmitComponent :routes="routes"
                                                  @submit-form="storeOrder"
                ></ClientOrderCreateSubmitComponent>
            </template>
            <template v-else>
                <ClientOrderCreateSubmitDisabledComponent
                ></ClientOrderCreateSubmitDisabledComponent>
            </template>
        </div>
    </div>
</template>

<script>
import ClientOrderCreateCartComponent from "@/Components/Client/Order/Create/Cart.vue";
import ClientOrderCreatePaymentComponent from "@/Components/Client/Order/Create/Payment.vue";
import ClientOrderCreateShippingComponent from "@/Components/Client/Order/Create/Shipping.vue";
import ClientOrderCreateSubmitComponent from "@/Components/Client/Order/Create/Submit.vue";
import ClientOrderCreateSubmitDisabledComponent from "@/Components/Client/Order/Create/SubmitDisabled.vue";
import ClientOrderCreateTotalComponent from "@/Components/Client/Order/Create/Total.vue";
import ErrorIndexComponent from "@/Components/Error/Index.vue";
import FormFieldComponent from "@/Components/Form/Field.vue";

export default {
    name: 'ClientOrderCreateFormComponent',
    components: {
        FormFieldComponent,
        ClientOrderCreateCartComponent,
        ClientOrderCreatePaymentComponent,
        ClientOrderCreateShippingComponent,
        ClientOrderCreateSubmitComponent,
        ClientOrderCreateSubmitDisabledComponent,
        ClientOrderCreateTotalComponent,
        ErrorIndexComponent,
    },
    props: {
        carts: Array,
        user: Object,
        shipping_methods: Array,
        payment_methods: Array,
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
            shipping: null,
            payment: null,
        }
    },
    methods: {
        setShipping(shipping) {
            this.shipping= shipping;
        },
        setPayment(payment) {
            this.payment= payment;
        },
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
