<template>
    <Link :href="route(routeName, entity.id)"
          method="post"
          class="mr-2"
    >
        <svg xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24"
             stroke-width="1.5"
             stroke="currentColor"
             class="size-4 cursor-pointer mx-auto"
        >
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"
            />
        </svg>
    </Link>
</template>

<script>
import {Link} from "@inertiajs/vue3";

export default {
    name: 'ButtonIndexReplicateComponent',
    components: {
        Link
    },
    props: {
        routeName: String,
        entity: Object,
    }
}
</script>

<style scoped>

</style>
