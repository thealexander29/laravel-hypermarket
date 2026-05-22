<template>
    <div>
        <div class="mb-4">
            <input type="file"
                   multiple
                   class="border border-gray-200 p-2 w-1/4"
                   @change.prevent="changeValue"
            >
        </div>
        <template v-if="dataModel[field.name] && field.type === 'image'">
            <div class="mb-4">
                <div class="flex justify-between">
                    <div v-for="image in dataModel[field.name]">
                        <img :src="image.url" :alt="image.url">
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script>
export default {
    name: 'InputFileMultipleComponent',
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
        changeValue(e) {
            this.dataModel[this.field.name] = e.target.files;
            this.$emit('change-data', this.dataModel);
        }
    }
}
</script>

<style scoped>

</style>
