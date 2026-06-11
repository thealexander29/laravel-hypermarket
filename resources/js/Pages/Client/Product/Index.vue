<template>
    <aside class="w-1/4 bg-gray-900 min-h-screen">
        <nav>
        </nav>
    </aside>
    <article class="w-3/4 bg-gray-50 p-4">
        <ClientProductIndexComponent :products="products"></ClientProductIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientProductIndexComponent from "@/Components/Client/Product/Index.vue";

export default {
    name: 'ClientProductIndex',
    components: {
        ClientProductIndexComponent,
    },
    layout: ClientLayout,
    props: {
        products: Array,
    }
}
</script>

<style scoped>

</style>
