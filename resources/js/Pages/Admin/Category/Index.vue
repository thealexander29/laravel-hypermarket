<template>
    <AdminEntityIndexComponent :entities="categories"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminCategoryIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        categories: Array,
    },
    data() {
        return {
            title: 'Категории',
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
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'show',
                    component: 'AdminEntityIndexShowComponent',
                },
                {
                    key: 'parent_id',
                    title: 'Родительская категория',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
