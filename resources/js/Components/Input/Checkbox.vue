<template>
    <div class="mb-4">
        <div class="p-2">
            <input type="checkbox"
                   :name="field.name"
                   :id="`${field.name}-field`"
                   class="mr-2"
                   value="1"
                   :checked="isChecked"
                   @change.prevent="changeValue"
            >
            <label :for="`${field.name}-field`">
                {{ field.placeholder }}
            </label>
        </div>
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputCheckboxComponent',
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
            isChecked: this.data[this.field.name] === 1,
        }
    },
    methods: {
        changeValue() {
            this.isChecked = this.isChecked === false;
            this.data[this.field.name] = this.isChecked ? 1 : 0;
            this.$emit('change-data', this.dataModel);
        }
    }
}
</script>

<style scoped>

</style>
