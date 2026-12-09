<template>
    <AdminEntityCreateComponent :routes="routes"
                                :fields="fields"
                                :values="values"
                                :title="title"
    ></AdminEntityCreateComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityCreateComponent from "@/Components/Admin/Entity/Create.vue";

export default {
    name: 'AdminUserCreate',
    layout: AdminLayout,
    components: {
        AdminEntityCreateComponent
    },
    props: {
        roles: Array,
    },
    data() {
        return {
            title: 'Добавить пользователя',
            routes: {
                index: 'admin.users.index',
                store: 'admin.users.store',
            },
            fields: [
                {
                    name: 'user',
                    type: 'object',
                    fields: [
                        {
                            name: 'name',
                            type: 'text',
                            placeholder: 'Имя',
                            component: 'InputTextComponent'
                        },
                        {
                            name: 'email',
                            type: 'email',
                            placeholder: 'Email',
                            component: 'InputEmailComponent'
                        },
                        {
                            name: 'phone',
                            type: 'tel',
                            placeholder: 'Номер телефона',
                            component: 'InputPhoneComponent'
                        },
                        {
                            name: 'password',
                            type: 'password',
                            placeholder: 'Пароль',
                            component: 'InputPasswordComponent'
                        },
                        {
                            name: 'password_confirmation',
                            type: 'password',
                            placeholder: 'Подтверждение пароля',
                            component: 'InputPasswordComponent'
                        },
                    ]
                },
                {
                    name: 'role_ids',
                    type: 'select',
                    placeholder: 'Роли',
                    values: this.roles,
                    component: 'InputSelectMultipleComponent'
                },
            ],
            values: {
                user: {
                    name: null,
                    email: null,
                    phone: null,
                    password: null,
                    password_confirmation: null,
                },
                role_ids: [],
            },
        }
    }
}
</script>

<style scoped>

</style>
