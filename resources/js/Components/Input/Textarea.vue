<template>
    <div class="mb-4">
        <textarea v-model="dataModel[field.name]"
                  :name="field.name"
                  :placeholder="field.placeholder"
                  class="border border-gray-200 p-2 w-1/4"
                  @change.prevent="changeValue"
        ></textarea>
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputTextareaComponent',
    components: {
        ErrorIndexComponent,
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
