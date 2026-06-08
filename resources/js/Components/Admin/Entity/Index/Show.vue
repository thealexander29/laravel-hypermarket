<template>
    <Link :href="params.link">{{ value }}</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'AdminEntityIndexShowComponent',
    components: {Link},
    props: [
        'value',
        'params'
    ]
}
</script>

<style scoped>

</style>
