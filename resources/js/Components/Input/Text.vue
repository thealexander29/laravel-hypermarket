<template>
    <div class="mb-4">
        <input v-model="dataModel[field.name]"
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
        'data',
        'field'
    ],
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
