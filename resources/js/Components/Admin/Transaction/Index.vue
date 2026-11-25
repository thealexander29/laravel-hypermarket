<template>
    <div class="p-4">
        <div class="mb-4">Транзакции</div>
        <div v-for="transaction in transactions" class="flex items-center mb-2">
            <div class="mr-2"
                 :class="getColorClass(transaction)"
                 :data-transaction-id="transaction.id"
            >
                {{ transaction.payment_uuid ?? 'Транзакция' }} от {{ transaction.date_added }} ({{ transaction.amount }}) - {{ transaction.status_title }}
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
