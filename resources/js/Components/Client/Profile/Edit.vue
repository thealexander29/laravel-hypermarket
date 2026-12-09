<template>
    <div>
        <div class="mb-4 text-lg">
            <h1>Профиль</h1>
        </div>
        <ClientOrderIndexLinkComponent></ClientOrderIndexLinkComponent>
        <MessageSuccessComponent :success="success" :message="successMessage"></MessageSuccessComponent>
        <FormIndexComponent :data="values"
                            :fields="fields"
                            :errors="errors"
                            :submitText="submitText"
                            :key="componentKey"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="updateProfile"
        ></FormIndexComponent>
    </div>
</template>

<script>
import ClientOrderIndexLinkComponent from "@/Components/Client/Order/IndexLink.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import MessageSuccessComponent from "@/Components/Message/Success.vue";

export default {
    name: 'ClientProfileEditComponent',
    components: {
        ClientOrderIndexLinkComponent,
        FormIndexComponent,
        MessageSuccessComponent,
    },
    props: {
        user: Object,
        mustVerifyEmail: Boolean,
        status: String,
    },
    data() {
        return {
            routes: {
                profile: {
                    update: 'profile.update',
                },
            },
            fields: [
                {
                    name: 'name',
                    type: 'text',
                    placeholder: 'Имя',
                    component: 'InputTextComponent'
                },
                {
                    name: 'email',
                    type: 'text',
                    placeholder: 'Email',
                    component: 'InputEmailComponent'
                },
                {
                    name: 'phone',
                    type: 'tel',
                    placeholder: 'Номер телефона',
                    component: 'InputPhoneComponent'
                },
            ],
            values: {
                name: this.$page.props.auth.user.name,
                email: this.$page.props.auth.user.email,
                phone: this.$page.props.auth.user.phone,
            },
            componentKey: 0,
            data: this.values,
            submitText: 'Редактировать',
            success: false,
            successMessage: 'Успешно обновлено!',
            errors: [],
        }
    },
    methods: {
        setData(data) {
            this.data = data;
            this.success = false;
        },
        updateProfile() {
            this.errors = [];
            axios.post(route(this.routes.profile.update), this.data)
            .then(result => {
                console.log(result);
                this.$nextTick(() => {
                    ++this.componentKey;
                    this.success = true;
                });
            })
            .catch(error => {
                console.log(error.response);
                if (error.response?.data?.errors) {
                    this.errors = error.response.data.errors;
                }
            });
        }
    }
}
</script>

<style scoped>

</style>
