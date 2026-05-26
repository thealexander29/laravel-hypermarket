<template>
    <div>
        <template v-if="field.type === 'object'">
            <template v-for="objectField in field.fields">
                <FormFieldComponent :data="data[field.name]"
                                    :field="objectField"
                                    @change-data="(updatedObjectData) => this.setObjectData(updatedObjectData, field.name)"
                ></FormFieldComponent>
            </template>
        </template>
        <template v-else>
            <component :is="field.component"
                       :data="data"
                       :field="field"
                       @change-data="(updatedData) => $emit('change-data', updatedData)"
            ></component>
        </template>
    </div>
</template>

<script>
import InputFileMultipleComponent from "@/Components/Input/FileMultiple.vue";
import InputParametersComponent from "@/Components/Input/Parameters.vue";
import InputSelectComponent from "@/Components/Input/Select.vue";
import InputTextComponent from "@/Components/Input/Text.vue";
import InputTextareaComponent from "@/Components/Input/Textarea.vue";

export default {
    name: 'FormFieldComponent',
    components: {
        InputFileMultipleComponent,
        InputParametersComponent,
        InputSelectComponent,
        InputTextComponent,
        InputTextareaComponent,
    },
    props: [
        'data',
        'field',
    ],
    methods: {
        setObjectData(updatedObjectData, fieldName) {
            let data = this.data;
            data[fieldName] = updatedObjectData;
            this.$emit('change-data', data);
        },
    }
}
</script>

<style scoped>

</style>
