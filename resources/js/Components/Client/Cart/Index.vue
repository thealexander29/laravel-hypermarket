<template>
    <div class="w-3/4 mx-auto">
        <table class="border-collapse border border-gray-200 table-auto w-full text-sm">
            <thead class="bg-gray-100 dark:bg-slate-800">
            <tr>
                <template v-for="column in columns">
                    <th :class="defaultColumnTitleClass">{{ column.title }}</th>
                </template>
                <th :class="defaultColumnTitleClass">Действия</th>
            </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-800">
                <tr v-for="(cart, index) in cartsModel">
                    <template v-for="column in columns">
                        <td :class="defaultColumnClass">
                            <component :is="column.component"
                                       :value="cart[column.key]"
                                       :routes="routes"
                                       :cart="cart"
                                       :product="cart.product"
                                       @change-cart="(updatedCart) => setCart(updatedCart, index)"
                            ></component>
                        </td>
                    </template>
                    <td :class="defaultColumnClass">
                        <div class="flex items-center justify-center">
                            <ClientCartButtonsDestroyComponent :routes="routes"
                                                               :cart="cart"
                                                               @destroy-cart="(deletedCart) => destroyCart(deletedCart)"
                            ></ClientCartButtonsDestroyComponent>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script>
import ClientCartIndexImageComponent from "@/Components/Client/Cart/Index/Image.vue";
import ClientCartIndexProductComponent from "@/Components/Client/Cart/Index/Product.vue";
import ClientCartIndexTextComponent from "@/Components/Client/Cart/Index/Text.vue";
import ClientCartIndexQuantityComponent from "@/Components/Client/Cart/Index/Quantity.vue";
import ClientCartButtonsDestroyComponent from "@/Components/Client/Cart/Buttons/Destroy.vue";

export default {
    name: 'ClientCartIndexComponent',
    components: {
        ClientCartButtonsDestroyComponent,
        ClientCartIndexImageComponent,
        ClientCartIndexProductComponent,
        ClientCartIndexTextComponent,
        ClientCartIndexQuantityComponent,
    },
    props: {
        carts: Array,
    },
    data() {
        return {
            routes: {
                carts: {
                    store: 'client.carts.store',
                    update: 'client.carts.update',
                    destroy: 'client.carts.destroy',
                },
                products: {
                    show: 'client.products.show',
                },
            },
            cartsModel: this.carts,
            defaultColumnTitleClass: 'border-b dark:border-slate-600 font-medium p-4 pb-3'
                + ' text-slate-400 dark:text-slate-200 text-center',
            defaultColumnClass: 'border-b border-slate-100 dark:border-slate-700 p-4'
                + ' text-slate-500 dark:text-slate-400 text-center ',
            columns: [
                {
                    key: 'id',
                    title: 'ID',
                    type: 'text',
                    component: 'ClientCartIndexTextComponent',
                },
                {
                    key: 'product',
                    title: 'Продукт',
                    type: 'product',
                    component: 'ClientCartIndexProductComponent',
                },
                {
                    key: 'product_image_url',
                    title: 'Изображение',
                    type: 'image',
                    component: 'ClientCartIndexImageComponent',
                },
                {
                    key: 'quantity',
                    title: 'Количество',
                    type: 'quantity',
                    component: 'ClientCartIndexQuantityComponent',
                },
                {
                    key: 'total_sum',
                    title: 'Сумма',
                    type: 'text',
                    component: 'ClientCartIndexTextComponent',
                },
            ],
        }
    },
    methods: {
        setCart(cart, index) {
            this.cartsModel[index] = cart;
        },
        destroyCart(cart) {
            this.cartsModel = this.cartsModel.filter(currentCart => currentCart.id !== cart.id);
            this.$page.props.auth.user.carts_total_sum = this.$page.props.auth.user.carts_total_sum - cart.total_sum;
        }
    }
}
</script>

<style scoped>

</style>
