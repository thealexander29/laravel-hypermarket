<template>
    <EntityEditComponent :entity="productGroup"
                         :routes="routes"
                         :fields="fields"
                         :values="values"
    ></EntityEditComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import EntityEditComponent from "@/Components/Entity/Edit.vue";

export default {
    name: 'AdminProductGroupEdit',
    layout: AdminLayout,
    components: {
        EntityEditComponent
    },
    props: {
        productGroup: Object,
    },
    data() {
        return {
            routes: {
                index: 'admin.product-groups.index',
                update: 'admin.product-groups.update',
            },
            fields: [
                {
                    name: 'title',
                    type: 'text',
                    placeholder: 'Заголовок',
                    component: 'InputTextComponent'
                },
            ],
            values: {
                title: this.productGroup.title,
            },
        }
    }
}
</script>

<style scoped>

</style>
