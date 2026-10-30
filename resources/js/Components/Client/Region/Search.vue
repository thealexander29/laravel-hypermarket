<template>
    <div>
        <div @click.prevent="toggleRegionInput" class="cursor-pointer">
            <template v-if="user?.region">
                <div>
                    {{ user.region.city }} ({{ user.region.region }})
                </div>
            </template>
            <template v-else>
                <div>{{ defaultText }}</div>
            </template>
        </div>
        <div v-if="isVisibleInput" class="absolute mt-2 bg-white">
            <div>
                <input v-model="query"
                       placeholder="Начните вводить регион"
                       @change.prevent="getRegions"
                />
            </div>
            <div v-if="regions" class="text-center border border-gray-300 mt-2">
                <template v-for="region in regions">
                    <div class="m-2 cursor-pointer"
                         @click="setRegion(region)"
                    >{{ region.city }} ({{ region.region }})</div>
                </template>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ClientRegionSearchComponent',
    props: {
        user: Object,
    },
    data() {
        return {
            routes: {
                region: {
                    search: 'client.regions.search',
                    save: 'client.regions.save',
                },
            },
            defaultText: 'Выберите регион',
            isVisibleInput: false,
            query: '',
            regions: null,
        }
    },
    methods: {
        toggleRegionInput() {
            this.isVisibleInput = !this.isVisibleInput;
        },
        getRegions() {
            if (this.query.length < 3) {
                this.regions = null;
                return;
            }
            axios.post(route(this.routes.region.search), {
                'query': this.query,
            })
            .then(result => {
                console.log(result);
                this.regions = result.data.data.regions;
            });
        },
        setRegion(region) {
            axios.post(route(this.routes.region.save, region.id))
            .then(result => {
                console.log(result);
                this.$page.props.auth.user = result.data.data.user;
                this.toggleRegionInput();
            });
        }
    }
}
</script>

<style scoped>

</style>
