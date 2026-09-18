<template>
    <div class="mb-4 border-b border-gray-500">
        <div class="mb-2">
            Транзакции:
        </div>
        <div v-for="transaction in order.transactions" class="mb-2">
            {{ transaction.payment_uuid }} от {{ transaction.date_added }} ({{ transaction.amount }}) - {{ transaction.status_title }}
        </div>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ClientOrderTransactionIndexComponent',
    components: {
        Link,
    },
    props: {
        order: Object,
    }
}
</script>

<style scoped>

</style>
