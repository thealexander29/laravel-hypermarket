<template>
    <div>
        <div class="flex gap-4 mb-4">
            <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
            <TitleH1Component :title="title"></TitleH1Component>
        </div>
        <MessageSuccessComponent :success="success" :message="successMessage"></MessageSuccessComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :errors="errors"
                            :submitText="submitText"
                            :key="componentKey"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="updateEntity"
        ></FormIndexComponent>
    </div>
</template>

<script>
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import MessageSuccessComponent from "@/Components/Message/Success.vue";
import TitleH1Component from "@/Components/Title/H1.vue";

export default {
    name: 'AdminEntityEditComponent',
    components: {
        TitleH1Component,
        ButtonBackComponent,
        FormIndexComponent,
        MessageSuccessComponent,
    },
    props: {
        title: String,
        entity: Object,
        routes: Object,
        fields: Array,
        values: Object,
    },
    data() {
        return {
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
        },
        updateEntity() {
            this.errors = [];
            axios.patch(route(this.routes.update, this.entity.id), this.data, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(result => {
                console.log(result);
                if (result.data?.data) {
                    this.setData(result.data.data);
                }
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
