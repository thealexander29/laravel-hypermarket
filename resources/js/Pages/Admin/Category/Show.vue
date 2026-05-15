<template>
    <EntityShowComponent :entity="category"
                         :routes="routes"
                         :rows="rows"
    ></EntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityShowComponent from "@/Components/Entity/Show.vue";

export default {
    name: 'AdminCategoryShow',
    layout: AdminLayout,
    components: {
        EntityShowComponent
    },
    props: {
        category: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.categories.index',
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'text',
                    component: 'EntityShowTextComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
