<template>
    <article class="w-full bg-gray-50 p-4 min-h-screen">
        <ClientCategoryIndexComponent :routes="routes"
                                      :categories="categories"
        ></ClientCategoryIndexComponent>
    </article>
</template>

<script>
import ClientLayout from "@/Layouts/ClientLayout.vue";
import ClientCategoryIndexComponent from "@/Components/Client/Category/Index.vue";

export default {
    name: 'ClientCategoryIndex',
    components: {
        ClientCategoryIndexComponent,
    },
    layout: ClientLayout,
    props: {
        categories: Array,
    },
    data() {
        return {
            routes: {
                categories: {
                    show: 'client.categories.show',
                },
            },
        }
    }
}
</script>

<style scoped>

</style>
