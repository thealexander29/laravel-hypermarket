<template>
    <Link class="inline-block py-2 px-3 bg-sky-600 border border-sky-700 text-white"
          :href="route(routeName)"
    >Вернуться</Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ButtonBackComponent',
    components: {
        Link
    },
    props: {
        routeName: String,
    }
}
</script>

<style scoped>

</style>
