<template>
    <div>
        <ButtonBackComponent :routeName="routes.index"></ButtonBackComponent>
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

export default {
    name: 'EntityCreateComponent',
    components: {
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
        }
    },
    methods: {
        setData(data) {
            this.data = data;
        },
        storeCategory() {
            axios.post(route(this.routes.store), this.data)
            .then(result => {
                console.log(result);
            });
        }
    }
}
</script>

<style scoped>

</style>
