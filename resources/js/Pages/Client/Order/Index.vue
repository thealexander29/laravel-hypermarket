<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientOrderIndexComponent :orders="orders"></ClientOrderIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientOrderIndexComponent from "@/Components/Client/Order/Index.vue";

export default {
    name: 'ClientOrderIndex',
    components: {
        ClientOrderIndexComponent,
    },
    layout: ClientLayout,
    props: {
        orders: Array,
    }
}
</script>

<style scoped>

</style>
