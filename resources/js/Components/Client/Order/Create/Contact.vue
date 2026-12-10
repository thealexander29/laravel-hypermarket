<template>
    <div class="mb-4">
        <template v-for="field in fields">
            <FormFieldComponent :data="contact"
                                :field="field"
                                :errors="errors"
                                :errorPrefix="'contact.'"
                                @change-data="(updatedContact) => $emit('change-contact', updatedContact)"
            ></FormFieldComponent>
        </template>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";
import FormFieldComponent from "@/Components/Form/Field.vue";

export default {
    name: 'ClientOrderCreateContactComponent',
    components: {
        FormFieldComponent,
        ErrorIndexComponent,
    },
    props: {
        contact: Object,
        fields: Object,
        errors: Object,
    }
}
</script>

<style scoped>

</style>
