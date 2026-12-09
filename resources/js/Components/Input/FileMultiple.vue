<template>
    <div>
        <div class="mb-4">
            <input type="file"
                   :name="field.name"
                   multiple
                   class="border border-gray-200 p-2 w-1/3"
                   @change.prevent="changeValue"
            >
        </div>
        <ErrorIndexComponent :errors="errors[errorFieldName]"></ErrorIndexComponent>
        <template v-if="currentValues && field.type === typeImage">
            <div class="mb-4">
                <div class="grid grid-cols-3">
                    <div v-for="image in currentValues">
                        <img :src="image.url"
                             :alt="image.url"
                             :class="[
                                   'mb-2',
                                   isDeletedFile(image) ? 'opacity-40' : ''
                               ]"
                        >
                        <div class="text-center">
                            <a href="#"
                               :class="[
                                   'inline-block px-2 py-1 mb-2 text-sm border text-gray-200',
                                   isDeletedFile(image) ? 'border-gray-400 bg-gray-400' : 'border-red-900 bg-red-800'
                               ]"
                               @click.prevent="toggleFile(image)"
                            >{{ isDeletedFile(image) ? 'Восстановить' : 'Удалить' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script>
import ErrorIndexComponent from "@/Components/Error/Index.vue";

export default {
    name: 'InputFileMultipleComponent',
    components: {
        ErrorIndexComponent,
    },
    props: {
        data: Object,
        field: Object,
        errors: Object,
        errorFieldName: String,
    },
    data() {
        return {
            dataModel: this.data,
            currentValues: this.data[this.field.name_current] ?? [],
            clearValues: this.data[this.field.name_clear] ?? [],
            typeImage: 'image',
        }
    },
    methods: {
        changeValue(e) {
            this.dataModel[this.field.name] = e.target.files;
            this.$emit('change-data', this.dataModel);
        },
        toggleFile(file) {
            if (this.clearValues.includes(file.id)) {
                this.clearValues = this.clearValues.filter(currentId => {
                    return currentId !== file.id;
                });
            } else {
                this.clearValues.push(file.id);
            }
            this.changeClearValues();
        },
        changeClearValues() {
            this.dataModel[this.field.name_clear] = this.clearValues;
            this.$emit('change-data', this.dataModel);
        },
        isDeletedFile(file) {
            return this.clearValues.includes(file.id);
        }
    }
}
</script>

<style scoped>

</style>
