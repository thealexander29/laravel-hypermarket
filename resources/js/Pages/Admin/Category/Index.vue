<template>
    <EntityIndexComponent :entities="categories"
                          :routes="routes"
                          :columns="columns"
    ></EntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityIndexComponent from "@/Components/Entity/Index.vue";

export default {
    name: 'AdminCategoryIndex',
    layout: AdminLayout,
    components: {
        EntityIndexComponent
    },
    props: {
        categories: Array,
    },
    data() {
        return {
            routes: {
                create: 'admin.categories.create',
                destroy: 'admin.categories.destroy',
                edit: 'admin.categories.edit',
                show: 'admin.categories.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'EntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'EntityIndexShowComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
