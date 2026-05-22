<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <MessageSuccessComponent :success="success" :message="successMessage"></MessageSuccessComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :submitText="submitText"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="storeCategory"
        ></FormIndexComponent>
    </div>
</template>

<script>
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import MessageSuccessComponent from "@/Components/Message/Success.vue";

export default {
    name: 'EntityCreateComponent',
    components: {
        MessageSuccessComponent,
        ButtonBackComponent,
        FormIndexComponent,
    },
    props: {
        routes: Object,
        fields: Array,
        values: Object,
    },
    data() {
        return {
            data: this.values,
            submitText: 'Добавить',
            success: false,
            successMessage: 'Успешно добавлено!',
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        storeCategory() {
            axios.post(route(this.routes.store), this.data, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(result => {
                console.log(result);
                this.success = true;
            });
        }
    },
    watch: {
        data: {
            handler(new_value, old_value) {
                this.success = false;
            },
            deep: true,
        }
    }
}
</script>

<style scoped>

</style>
