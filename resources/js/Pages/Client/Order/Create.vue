<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientOrderCreateComponent :carts="carts"
                                    :user="user"
                                    :shipping_methods="shipping_methods"
                                    :payment_methods="payment_methods"
        ></ClientOrderCreateComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientOrderCreateComponent from "@/Components/Client/Order/Create.vue";

export default {
    name: 'ClientOrderIndex',
    components: {
        ClientOrderCreateComponent,
    },
    layout: ClientLayout,
    props: {
        carts: Array,
        user: Object,
        shipping_methods: Array,
        payment_methods: Array,
    }
}
</script>

<style scoped>

</style>
