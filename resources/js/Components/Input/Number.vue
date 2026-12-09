<template>
    <div class="mb-4">
        <input v-model="dataModel[field.name]"
               :name="field.name"
               type="number"
               :placeholder="field.placeholder"
               class="border border-gray-200 p-2 w-1/3"
               :min="`${field.min ?? ''}`"
               :max="`${field.max ?? ''}`"
               @change.prevent="changeValue"
        >
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputNumberComponent',
    components: {
        ErrorIndexComponent
    },
    props: {
        data: Object,
        field: Object,
        errors: Object,
        errorFieldName: String,
    },
    data() {
        return {
            dataModel: this.data,
        }
    },
    methods: {
        changeValue() {
            this.$emit('change-data', this.dataModel);
        }
    }
}
</script>

<style scoped>

</style>
