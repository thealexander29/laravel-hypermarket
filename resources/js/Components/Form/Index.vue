<template>
    <div>
        <template v-for="field in fields">
            <component :is="field.component"
                       :data="data"
                       :field="field"
                       @change-data="(updatedData) => $emit('change-data', updatedData)"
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
        'data',
        'fields',
        'submitText'
    ]
}
</script>

<style scoped>

</style>
