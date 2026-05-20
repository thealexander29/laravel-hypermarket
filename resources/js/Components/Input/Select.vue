<template>
    <div class="mb-4">
        <select v-model="dataModel[field.name]"
                @change.prevent="changeValue"
                class="border border-gray-200 p-2 w-1/4"
        >
            <option :value="null" selected>{{ field.placeholder }}</option>
            <template v-for="value in field.values">
                <option :value="value.id ?? value.value">{{ value.title }}</option>
            </template>
        </select>
    </div>
</template>

<script>
export default {
    name: 'InputSelectComponent',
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
