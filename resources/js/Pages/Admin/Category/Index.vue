<template>
    <div>
        <ButtonCreateComponent :routeName="createRouteName"></ButtonCreateComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonCreateComponent from "@/Components/Button/Create.vue";

export default {
    name: 'AdminCategoryIndex',
    layout: AdminLayout,
    components: {
        ButtonCreateComponent,
    },
    data() {
        return {
            createRouteName: 'admin.categories.create',
        }
    },
}
</script>

<style scoped>

</style>
