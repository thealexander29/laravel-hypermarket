<template>
    <div>
        <template v-for="field in fields">
            <FormFieldComponent :data="data"
                                :field="field"
                                @change-data="(updatedData) => $emit('change-data', updatedData)"
            ></FormFieldComponent>
        </template>
        <InputSubmitComponent :submitText="submitText"
                              @submit-form="$emit('submit-form')"
        ></InputSubmitComponent>
    </div>
</template>

<script>
import FormFieldComponent from "@/Components/Form/Field.vue";
import InputSubmitComponent from "@/Components/Input/Submit.vue";

export default {
    name: 'FormIndexComponent',
    components: {
        FormFieldComponent,
        InputSubmitComponent,
    },
    props: [
        'data',
        'fields',
        'submitText'
    ]
}
</script>

<style scoped>

</style>
