<template>
    <div class="p-4">
        <div class="mb-4">Отгрузки</div>
        <template v-if="deliveriesModel">
            <div v-for="delivery in deliveriesModel" class="flex items-center mb-2">
                <div class="mr-4 my-2"
                     :class="getColorClass(delivery)"
                     :data-delivery-id="delivery.id"
                >
                    <span>
                    {{ delivery.shipping_method.title }}
                    <strong>{{ delivery.shipping_name }}</strong>
                    сроком от <strong>{{ delivery.min_term }}</strong>
                    <template v-if="delivery.max_term > delivery.min_term">
                        до <strong>{{ delivery.max_term }}</strong>
                    </template>
                    дней
                    <template v-if="delivery.cost > 0">
                        на сумму <strong>{{ delivery.cost }}</strong>
                    </template>
                    - {{ delivery.status_title }}
                </span>
                </div>
                <div v-if="delivery.can_send">
                    <AdminDeliverySendComponent :routes="routes"
                                                :delivery="delivery"
                                                @change-deliveries="(newDeliveries) => setDeliveries(newDeliveries)"
                    ></AdminDeliverySendComponent>
                </div>
                <div v-if="delivery.can_set_ready">
                    <AdminDeliverySetReadyComponent :routes="routes"
                                                    :delivery="delivery"
                                                    @change-deliveries="(newDeliveries) => setDeliveries(newDeliveries)"
                    ></AdminDeliverySetReadyComponent>
                </div>
            </div>
        </template>
    </div>
</template>

<script>
import AdminDeliverySendComponent from "@/Components/Admin/Delivery/Send.vue";
import AdminDeliverySetReadyComponent from "@/Components/Admin/Delivery/SetReady.vue";

export default {
    name: 'AdminDeliveryIndexComponent',
    components: {
        AdminDeliverySendComponent,
        AdminDeliverySetReadyComponent,
    },
    props: {
        routes: Object,
        deliveries: Array,
    },
    data() {
        return {
            deliveriesModel: this.deliveries,
        }
    },
    methods: {
        getColorClass(delivery) {
            if (delivery.is_delivered || delivery.is_ready) {
                return 'text-green-600';
            }
            if (delivery.is_canceled || delivery.is_invalided) {
                return 'text-red-600';
            }
            return '';
        },
        setDeliveries(newDeliveries) {
            this.deliveriesModel = null;
            this.deliveriesModel = newDeliveries;
        }
    }
}
</script>

<style scoped>

</style>
