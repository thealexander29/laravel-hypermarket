<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientOrderCreateTransactionComponent :order="order"></ClientOrderCreateTransactionComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientOrderCreateTransactionComponent from "@/Components/Client/Order/CreateTransaction.vue";

export default {
    name: 'ClientOrderCreateTransaction',
    components: {
        ClientOrderCreateTransactionComponent,
    },
    layout: ClientLayout,
    props: {
        order: Object,
    }
}
</script>

<style scoped>

</style>
