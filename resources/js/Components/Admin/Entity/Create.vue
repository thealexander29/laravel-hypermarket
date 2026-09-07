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
                            @submit-form="storeEntity"
        ></FormIndexComponent>
    </div>
</template>

<script>
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";
import MessageSuccessComponent from "@/Components/Message/Success.vue";
import TitleH1Component from "@/Components/Title/H1.vue";

export default {
    name: 'AdminEntityCreateComponent',
    components: {
        TitleH1Component,
        ButtonBackComponent,
        FormIndexComponent,
        MessageSuccessComponent,
    },
    props: {
        title: String,
        routes: Object,
        fields: Array,
        values: Object,
    },
    data() {
        return {
            componentKey: 0,
            data: JSON.parse(JSON.stringify(this.values)),
            submitText: 'Добавить',
            success: false,
            successMessage: 'Успешно добавлено!',
            errors: [],
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        storeEntity() {
            this.errors = [];
            axios.post(route(this.routes.store), this.data, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
            .then(result => {
                console.log(result);
                if (result.data?.data) {
                    this.data = JSON.parse(JSON.stringify(this.values));
                    this.appendEntity(result.data.data, this.fields);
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
        },
        appendEntity(entity, fields) {
            for (const field of fields) {
                if (field.type === 'object' && field.fields) {
                    this.appendEntity(entity[field.name], field.fields);
                    continue;
                }
                if (field.append && field.values) {
                    field.values.push(entity);
                }
            }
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
