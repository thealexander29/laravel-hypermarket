<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientCartIndexComponent :carts="carts"
                                  :user="user"
        ></ClientCartIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientCartIndexComponent from "@/Components/Client/Cart/Index.vue";

export default {
    name: 'ClientCartIndex',
    components: {
        ClientCartIndexComponent,
    },
    layout: ClientLayout,
    props: {
        carts: Array,
        user: Object,
    }
}
</script>

<style scoped>

</style>
