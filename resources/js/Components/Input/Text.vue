<template>
    <div class="mb-4">
        <input v-model="form[field.name]"
               :type="field.type"
               :placeholder="field.placeholder"
               class="border border-gray-200 p-2 w-1/4"
               @change.prevent="changeValue"
        >
    </div>
</template>

<script>
export default {
    name: 'InputTextComponent',
    props: [
        'form',
        'field'
    ],
    data() {
        return {
            formModel: this.form,
        }
    },
    methods: {
        changeValue() {
            this.$emit('change-form', this.formModel);
        }
    }
}
</script>

<style scoped>

</style>
