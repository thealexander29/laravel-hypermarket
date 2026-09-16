<template>
    <div class="mb-4">
        <select v-model="dataModel[field.name]"
                @change.prevent="changeValue"
                :name="field.name"
                class="border border-gray-200 p-2 w-1/4"
                multiple
        >
            <template v-for="value in field.values">
                <option :value="value.id">{{ value.title }}</option>
            </template>
        </select>
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputSelectMultipleComponent',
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
