<template>
    <div>
        <template v-for="field in fields">
            <FormFieldComponent :data="data"
                                :field="field"
                                @change-data="(updatedData) => $emit('change-data', updatedData)"
            ></FormFieldComponent>
        </template>
        <FormSubmitComponent :submitText="submitText"
                              @submit-form="$emit('submit-form')"
        ></FormSubmitComponent>
    </div>
</template>

<script>
import FormFieldComponent from "@/Components/Form/Field.vue";
import FormSubmitComponent from "@/Components/Form/Submit.vue";

export default {
    name: 'FormIndexComponent',
    components: {
        FormFieldComponent,
        FormSubmitComponent,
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
