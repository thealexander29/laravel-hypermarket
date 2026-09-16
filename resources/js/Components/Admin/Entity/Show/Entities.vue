<template>
    <div>
        <template v-for="valueEntity in value">
            <div>
                <span>{{ valueEntity.id }}: {{ valueEntity?.title }}</span>
            </div>
        </template>
    </div>
</template>

<script>
export default {
    name: 'AdminEntityShowEntitiesComponent',
    props: {
        value: Array,
    }
}
</script>

<style scoped>

</style>
