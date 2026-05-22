<template>
    <div>
        <div class="mb-4">
            <input type="file"
                   multiple
                   class="border border-gray-200 p-2 w-1/4"
                   @change.prevent="changeValue"
            >
        </div>
        <template v-if="currentValues && field.type === typeImage">
            <div class="mb-4">
                <div class="grid grid-cols-3">
                    <div v-for="image in currentValues">
                        <img :src="image.url"
                             :alt="image.url"
                             class="mb-2"
                        >
                        <div class="text-center">
                            <a href="#"
                               class="inline-block px-2 py-1 mb-2 text-sm bg-red-800 text-gray-200 border border-red-900"
                               @click.prevent="deleteFile(image)"
                            >Удалить</a>
                        </div>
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
            currentValues: this.data[this.field.name_current],
            typeImage: 'image',
        }
    },
    methods: {
        changeValue(e) {
            this.dataModel[this.field.name] = e.target.files;
            this.$emit('change-data', this.dataModel);
        },
        deleteFile(file) {
            axios.delete(route('admin.images.destroy', file.id))
            .then(result => {
                this.currentValues = this.currentValues.filter(
                    currentFile => currentFile.id !== file.id
                );
            });
        }
    }
}
</script>

<style scoped>

</style>
