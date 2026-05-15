<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
        <FormIndexComponent :data="data"
                            :fields="fields"
                            :submitText="submitText"
                            @change-data="(updatedData) => setData(updatedData)"
                            @submit-form="updateEntity"
        ></FormIndexComponent>
    </div>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout.vue";
import ButtonBackComponent from "@/Components/Button/Back.vue";
import FormIndexComponent from "@/Components/Form/Index.vue";

export default {
    name: 'EntityEditComponent',
    layout: AdminLayout,
    components: {
        ButtonBackComponent,
        FormIndexComponent,
    },
    props: {
        entity: Object,
        routes: Object,
        fields: Array,
        values: Object,
    },
    data() {
        return {
            data: this.values,
            submitText: 'Редактировать',
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        updateEntity() {
            axios.patch(route(this.routes.update, this.entity.id), this.data)
            .then(result => {
                console.log(result);
            });
        }
    }
}
</script>

<style scoped>

</style>
