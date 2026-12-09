<template>
    <div class="mb-4">
        <template v-if="isVisibleDestroyButton">
            <div class="mb-2">
                Удаление профиля является безвозвратным! Точно хотите удалить профиль?
            </div>
            <InputPasswordComponent :data="data"
                                    :field="field"
                                    :errors="errors"
                                    :errorFieldName="errorFieldName"
                                    @change-data="(updatedData) => setData(updatedData)"
            ></InputPasswordComponent>
            <div class="inline-block py-2 px-3 bg-red-800 border border-red-900 text-center text-white cursor-pointer"
                 @click.prevent="destroyProfile"
            >Все равно удалить профиль</div>
        </template>
        <template v-else>
            <div class="inline-block py-2 px-3 bg-red-800 border border-red-900 text-center text-white cursor-pointer"
                 @click.prevent="showDestroyButton"
            >Удалить профиль</div>
        </template>
    </div>
</template>

<script>
import {Link} from "@inertiajs/vue3";
import InputPasswordComponent from "@/Components/Input/Password.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'ClientProfileDestroyComponent',
    components: {
        FormIndexComponent,
        InputPasswordComponent,
        Link
    },
    data() {
        return {
            routes: {
                auth: {
                    profile: {
                        destroy: 'profile.destroy',
                    },
                },
            },
            isVisibleDestroyButton: false,
            data: {
                password: null,
            },
            field: {
                name: 'password',
                placeholder: 'Введите текущий пароль'
            },
            errors: {},
            errorFieldName: 'password',
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        showDestroyButton() {
            this.isVisibleDestroyButton = true;
        },
        destroyProfile() {
            this.errors = [];
            axios.delete(route(this.routes.auth.profile.destroy), {
                params: this.data
            })
            .then(result => {
                console.log(result);
                this.$inertia.visit('/');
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
