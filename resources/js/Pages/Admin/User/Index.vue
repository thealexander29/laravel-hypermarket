<template>
    <AdminEntityIndexComponent :entities="users"
                               :routes="routes"
                               :columns="columns"
                               :title="title"
    ></AdminEntityIndexComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityIndexComponent from "@/Components/Admin/Entity/Index.vue";

export default {
    name: 'AdminUserIndex',
    layout: AdminLayout,
    components: {
        AdminEntityIndexComponent
    },
    props: {
        users: Array,
    },
    data() {
        return {
            title: 'Пользователи',
            routes: {
                create: 'admin.users.create',
                destroy: 'admin.users.destroy',
                edit: 'admin.users.edit',
                show: 'admin.users.show',
            },
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'name',
                    title: 'Имя',
                    type: 'show',
                    component: 'AdminEntityIndexShowComponent',
                },
                {
                    key: 'email',
                    title: 'Email',
                    type: 'text',
                    component: 'AdminEntityIndexTextComponent',
                },
                {
                    key: 'phone',
                    title: 'Номер телефона',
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
