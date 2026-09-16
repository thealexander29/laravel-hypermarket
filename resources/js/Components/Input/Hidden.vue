<template>
    <div class="mb-4">
        <input v-model="dataModel[field.name]"
               :name="field.name"
               type="hidden"
        >
    </div>
</template>

<script>
export default {
    name: 'InputHiddenComponent',
    props: {
        data: Object,
        field: Object,
    },
    data() {
        return {
            dataModel: this.data,
        }
    }
}
</script>

<style scoped>

</style>
