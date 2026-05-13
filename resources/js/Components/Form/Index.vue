<template>
    <div>
        <template v-for="field in fields">
            <component :is="field.component"
                       :form="form"
                       :field="field"
                       @change-form="(newForm) => $emit('change-form', newForm)"
            ></component>
        </template>
        <InputSubmitComponent :submitText="submitText"
                              @submit-form="$emit('submit-form')"
        ></InputSubmitComponent>
    </div>
</template>

<script>
import InputSelectComponent from "@/Components/Input/Select.vue";
import InputSubmitComponent from "@/Components/Input/Submit.vue";
import InputTextComponent from "@/Components/Input/Text.vue";

export default {
    name: 'FormIndexComponent',
    components: {
        InputSelectComponent,
        InputSubmitComponent,
        InputTextComponent,
    },
    props: [
        'form',
        'fields',
        'submitText'
    ]
}
</script>

<style scoped>

</style>
