<template>
    <AdminEntityShowComponent :entity="category"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminCategoryShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        category: Object,
    },
    data() {
        return {
            title: this.category.title,
            routes: {
                destroy: 'admin.categories.destroy',
                edit: 'admin.categories.edit',
                index: 'admin.categories.index',
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'title',
                    title: 'Заголовок',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'parent_id',
                    title: 'ID родительской категории',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
