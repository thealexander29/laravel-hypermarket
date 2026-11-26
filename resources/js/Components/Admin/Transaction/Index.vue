<template>
    <div class="p-4">
        <div class="mb-4">Транзакции</div>
        <div v-for="transaction in transactions" class="flex items-center mb-2">
            <div class="mr-2"
                 :class="getColorClass(transaction)"
                 :data-transaction-id="transaction.id"
            >
                <span>
                    {{ transaction.payment_method.title }}
                    <strong v-if="transaction.payment_uuid">{{ transaction.payment_uuid }}</strong>
                    на сумму
                    <strong>{{ transaction.amount }}</strong>
                    - {{ transaction.status_title }}
                </span>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'AdminTransactionIndexComponent',
    props: {
        transactions: Array,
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
