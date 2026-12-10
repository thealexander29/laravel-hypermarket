<template>
    <div>
        <ClientOrderCreateCartComponent :carts="cartsModel"></ClientOrderCreateCartComponent>
        <div class="mb-4">
            <div class="mb-4 text-lg">
                Способ доставки:
            </div>
            <ClientOrderCreateShippingComponent :shipping_methods="shippingMethods"
                                                :selected_shipping_method="shippingMethod"
                                                :selected_shipping="shipping"
                                                @change-shipping="(newShippingMethod, newShipping) => setShippingData(newShippingMethod, newShipping)"
            ></ClientOrderCreateShippingComponent>
        </div>
        <div class="mb-4">
            <div class="mb-4 text-lg">
                Способ оплаты:
            </div>
            <template v-if="loaded">
                <ClientOrderCreatePaymentComponent :payment_methods="paymentMethods"
                                                   :selected_payment_method="paymentMethod"
                                                   @change-payment-method="(newPaymentMethod) => setPaymentMethod(newPaymentMethod)"
                ></ClientOrderCreatePaymentComponent>
            </template>
            <template v-else>
                <div class="mb-4">Загрузка...</div>
            </template>
        </div>
        <div class="mb-4">
            <div class="mb-4 text-lg">
                Контактные данные:
            </div>
            <template v-if="loaded">
                <ClientOrderCreateContactComponent :contact="contact"
                                                   :fields="contactFields"
                                                   :errors="errors"
                                                   @change-contact="(updatedContact) => setContact(updatedContact)"
                ></ClientOrderCreateContactComponent>
            </template>
            <template v-else>
                <div class="mb-4">Загрузка...</div>
            </template>
        </div>
        <template v-if="loaded">
            <ClientOrderCreateTotalComponent :shipping_method="shippingMethod"
                                             :shipping="shipping"
                                             :delivery="delivery"
                                             :payment_method="paymentMethod"
                                             :total_sum="totalSum"
            ></ClientOrderCreateTotalComponent>
        </template>
        <div class="mb-4" v-if="errors[errorSubmitFieldName]">
            <ErrorIndexComponent :errors="errors[errorSubmitFieldName]"></ErrorIndexComponent>
        </div>
        <div class="flex justify-between">
            <template v-if="canStoreOrder()">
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
import ClientOrderCreateContactComponent from "@/Components/Client/Order/Create/Contact.vue";
import ClientOrderCreatePaymentComponent from "@/Components/Client/Order/Create/Payment.vue";
import ClientOrderCreateShippingComponent from "@/Components/Client/Order/Create/Shipping.vue";
import ClientOrderCreateSubmitComponent from "@/Components/Client/Order/Create/Submit.vue";
import ClientOrderCreateSubmitDisabledComponent from "@/Components/Client/Order/Create/SubmitDisabled.vue";
import ClientOrderCreateTotalComponent from "@/Components/Client/Order/Create/Total.vue";
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'ClientOrderCreateFormComponent',
    components: {
        ClientOrderCreateCartComponent,
        ClientOrderCreateContactComponent,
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
    },
    data() {
        return {
            routes: {
                carts: {
                    index: 'client.carts.index',
                },
                orders: {
                    calculate: 'client.orders.calculate',
                    store: 'client.orders.store',
                },
            },
            errors: {},
            errorSubmitFieldName: 'order',
            cartsModel: this.carts,
            loaded: false,
            shippingMethods: null,
            shippingMethod: null,
            shipping: null,
            delivery: null,
            paymentMethods: null,
            paymentMethod: null,
            totalSum: null,
            contact: {
                name: this.user.name,
                email: this.user.email,
                phone: this.user.phone,
            },
            contactFields: {
                name: {
                    name: 'name',
                    type: 'text',
                    placeholder: 'Введите имя',
                    component: 'InputTextComponent'
                },
                email: {
                    name: 'email',
                    type: 'email',
                    placeholder: 'Введите email',
                    component: 'InputEmailComponent'
                },
                phone: {
                    name: 'phone',
                    type: 'tel',
                    placeholder: 'Введите номер телефона',
                    component: 'InputPhoneComponent'
                },
            },
        }
    },
    mounted() {
        this.calculateOrder();
    },
    methods: {
        setShippingData(shippingMethod, shipping) {
            this.shippingMethod = shippingMethod;
            this.shipping = shipping;
            this.calculateOrder();
        },
        setPaymentMethod(payment) {
            this.paymentMethod = payment;
            this.calculateOrder();
        },
        setContact(contact) {
            this.contact = contact;
        },
        calculateOrder() {
            this.loaded = false;
            axios.post(route(this.routes.orders.calculate), {
                shipping_method_id: this.shippingMethod?.id,
                shipping_uuid: this.shipping?.uuid,
                payment_method_id: this.paymentMethod?.id,
            })
            .then(result => {
                console.log(result);
                this.shippingMethods = result.data.data.shipping_methods;
                this.shippingMethod = result.data.data.shipping_method;
                this.shipping = result.data.data.shipping;
                this.delivery = result.data.data.delivery;
                this.paymentMethods = result.data.data.payment_methods;
                this.paymentMethod = result.data.data.payment_method;
                this.totalSum = result.data.data.total_sum;
            })
            .catch(error => {
                console.log(error.response);
            })
            .finally(v => {
                this.loaded = true;
            });
        },
        canStoreOrder() {
            return this.loaded
                && this.shippingMethod !== null
                && this.shipping !== null
                && this.paymentMethod !== null
                && this.contact.name
                && this.contact.email
                && this.contact.phone;
        },
        storeOrder() {
            this.errors = {};
            axios.post(route(this.routes.orders.store), {
                shipping_method_id: this.shippingMethod.id,
                shipping_uuid: this.shipping.uuid,
                payment_method_id: this.paymentMethod.id,
                contact: this.contact,
            })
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
