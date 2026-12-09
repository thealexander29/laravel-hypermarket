<template>
    <AdminEntityShowComponent :entity="user"
                              :routes="routes"
                              :rows="rows"
                              :title="title"
    ></AdminEntityShowComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityShowComponent from "@/Components/Admin/Entity/Show.vue";

export default {
    name: 'AdminUserShow',
    layout: AdminLayout,
    components: {
        AdminEntityShowComponent
    },
    props: {
        user: Object,
    },
    data() {
        return {
            title: 'Пользователь #' + this.user.id,
            routes: {
                destroy: 'admin.users.destroy',
                edit: 'admin.users.edit',
                index: 'admin.users.index',
            },
            rows: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'name',
                    title: 'Имя',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'email',
                    title: 'Email',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'phone',
                    title: 'Номер телефона',
                    type: 'text',
                    component: 'AdminEntityShowTextComponent',
                },
                {
                    key: 'roles',
                    title: 'Роли',
                    type: 'text_multiple',
                    component: 'AdminEntityShowEntitiesComponent',
                },
            ],
        }
    },
}
</script>

<style scoped>

</style>
