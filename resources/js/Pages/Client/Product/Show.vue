<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientProductShowComponent :product="product"
                                    :breadcrumbs="breadcrumbs"
                                    :groupedParameterProducts="groupedParameterProducts"
        ></ClientProductShowComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientProductShowComponent from "@/Components/Client/Product/Show.vue";

export default {
    name: 'ClientProductShow',
    components: {
        ClientProductShowComponent,
    },
    layout: ClientLayout,
    props: {
        breadcrumbs: Array,
        product: Object,
        groupedParameterProducts: Array,
    }
}
</script>

<style scoped>

</style>
