<template>
    <div>
        <template v-if="field.type === 'object'">
            <template v-for="objectField in field.fields">
                <FormFieldComponent :data="data[field.name]"
                                    :field="objectField"
                                    :errors="errors"
                                    :errorPrefix="makeErrorPrefix(field)"
                                    @change-data="(updatedObjectData) => this.setObjectData(updatedObjectData, field.name)"
                ></FormFieldComponent>
            </template>
        </template>
        <template v-else>
            <component :is="field.component"
                       :data="data"
                       :field="field"
                       :errors="errors"
                       :errorFieldName="makeErrorFieldName(field)"
                       @change-data="(updatedData) => $emit('change-data', updatedData)"
            ></component>
        </template>
    </div>
</template>

<script>
import InputCheckboxComponent from "@/Components/Input/Checkbox.vue";
import InputEmailComponent from "@/Components/Input/Email.vue";
import InputHiddenComponent from "@/Components/Input/Hidden.vue";
import InputFileMultipleComponent from "@/Components/Input/FileMultiple.vue";
import InputNumberComponent from "@/Components/Input/Number.vue";
import InputParametersComponent from "@/Components/Input/Parameters.vue";
import InputPasswordComponent from "@/Components/Input/Password.vue";
import InputPhoneComponent from "@/Components/Input/Phone.vue";
import InputSelectComponent from "@/Components/Input/Select.vue";
import InputSelectMultipleComponent from "@/Components/Input/SelectMultiple.vue";
import InputTextComponent from "@/Components/Input/Text.vue";
import InputTextareaComponent from "@/Components/Input/Textarea.vue";

export default {
    name: 'FormFieldComponent',
    components: {
        InputCheckboxComponent,
        InputEmailComponent,
        InputHiddenComponent,
        InputFileMultipleComponent,
        InputNumberComponent,
        InputParametersComponent,
        InputPasswordComponent,
        InputPhoneComponent,
        InputSelectComponent,
        InputSelectMultipleComponent,
        InputTextComponent,
        InputTextareaComponent,
    },
    props: {
        data: Object,
        field: Object,
        errors: Object,
        errorPrefix: String,
    },
    methods: {
        setObjectData(updatedObjectData, fieldName) {
            let data = this.data;
            data[fieldName] = updatedObjectData;
            this.$emit('change-data', data);
        },
        makeErrorPrefix(field) {
            return this.makeErrorFieldName(field) + '.';
        },
        makeErrorFieldName(field) {
            return (this.errorPrefix ?? '') + field.name;
        }
    }
}
</script>

<style scoped>

</style>
