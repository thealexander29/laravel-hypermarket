<template>
    <div class="mb-4">
        <a href="#"
           class="inline-block py-2 px-3 bg-indigo-600 border border-indigo-700 text-white"
           @click.prevent="submitForm"
        >{{ submitText }}</a>
    </div>
</template>

<script>
export default {
    name: 'FormSubmitComponent',
    props: {
        submitText: String,
    },
    methods: {
        submitForm() {
            this.$emit('submit-form');
        }
    }
}
</script>

<style scoped>

</style>
