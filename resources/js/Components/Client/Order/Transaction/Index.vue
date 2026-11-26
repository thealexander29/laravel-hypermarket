<template>
    <div class="mb-4 border-b border-gray-500">
        <div class="mb-2">
            Транзакции:
        </div>
        <div v-for="transaction in order.transactions"
             class="mb-2 flex mx-auto"
             :class="getColorClass(transaction)"
        >
            <div class="mr-4 my-2">
                <span>
                    {{ transaction.payment_method.title }}
                    <strong v-if="transaction.payment_uuid">{{ transaction.payment_uuid }}</strong>
                    на сумму
                    <strong>{{ transaction.amount }}</strong>
                    - {{ transaction.status_title }}
                </span>
            </div>
            <div v-if="transaction.can_pay">
                <ClientOrderTransactionUpdateComponent :routes="routes"
                                                       :order="order"
                                                       :transaction="transaction"
                ></ClientOrderTransactionUpdateComponent>
            </div>
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import ClientOrderTransactionUpdateComponent from "@/Components/Client/Order/Transaction/Update.vue";

export default {
    name: 'ClientOrderTransactionIndexComponent',
    components: {
        ClientOrderTransactionUpdateComponent,
        Link,
    },
    props: {
        routes: Object,
        order: Object,
    },
    methods: {
        getColorClass(transaction) {
            if (transaction.is_paid) {
                return 'text-green-600';
            }
            if (transaction.is_canceled) {
                return 'text-red-600';
            }
            return '';
        }
    }
}
</script>

<style scoped>

</style>
