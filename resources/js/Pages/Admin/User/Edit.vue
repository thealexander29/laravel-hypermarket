<template>
    <AdminEntityEditComponent :entity="user"
                              :routes="routes"
                              :fields="fields"
                              :values="values"
                              :title="title"
    ></AdminEntityEditComponent>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import AdminEntityEditComponent from "@/Components/Admin/Entity/Edit.vue";

export default {
    name: 'AdminUserEdit',
    layout: AdminLayout,
    components: {
        AdminEntityEditComponent
    },
    props: {
        user: Object,
        roles: Array,
    },
    data() {
        return {
            title: 'Редактировать пользователя',
            routes: {
                index: 'admin.users.index',
                update: 'admin.users.update',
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
                    name: this.user.name,
                    email: this.user.email,
                    phone: this.user.phone,
                    password: null,
                    password_confirmation: null,
                },
                role_ids: this.user.role_ids,
            },
        }
    }
}
</script>

<style scoped>

</style>
