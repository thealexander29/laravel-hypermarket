<template>
    <div class="mb-4">
        <select v-model="form[field.name]"
                @change.prevent="changeValue"
                class="border border-gray-200 p-2 w-1/4"
        >
            <option :value="null" disabled selected>{{ field.placeholder }}</option>
            <template v-for="value in field.values">
                <option :value="value.id">{{ value.title }}</option>
            </template>
        </select>
    </div>
</template>

<script>
export default {
    name: 'InputSelectComponent',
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
