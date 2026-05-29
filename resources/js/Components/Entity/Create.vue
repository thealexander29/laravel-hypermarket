<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <MessageSuccessComponent :success="success" :message="successMessage"></MessageSuccessComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :submitText="submitText"
                            :key="componentKey"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="storeEntity"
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
        ButtonBackComponent,
        FormIndexComponent,
        MessageSuccessComponent,
    },
    props: {
        routes: Object,
        fields: Array,
        values: Object,
    },
    data() {
        return {
            componentKey: 0,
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
        storeEntity() {
            axios.post(route(this.routes.store), this.data, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(result => {
                console.log(result);
                if (result.data) {
                    this.setData(result.data);
                }
                this.$nextTick(() => {
                    ++this.componentKey;
                    this.success = true;
                });
            });
        }
    },
    watch: {
        data: {
            handler() {
                this.success = false;
            },
            deep: true,
        }
    }
}
</script>

<style scoped>

</style>
