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
                <tr v-for="cart in cartsData">
                    <template v-for="column in columns">
                        <td :class="defaultColumnClass">
                            <component :is="column.component"
                                       :value="cart[column.key]"
                            ></component>
                        </td>
                    </template>
                    <td :class="defaultColumnClass"></td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script>
import ClientCartIndexImageComponent from "@/Components/Client/Cart/Index/Image.vue";
import ClientCartIndexProductComponent from "@/Components/Client/Cart/Index/Product.vue";
import ClientCartIndexTextComponent from "@/Components/Client/Cart/Index/Text.vue";

export default {
    name: 'ClientCartIndexComponent',
    components: {
        ClientCartIndexImageComponent,
        ClientCartIndexProductComponent,
        ClientCartIndexTextComponent,
    },
    props: {
        carts: Array,
    },
    data() {
        return {
            cartsData: this.carts,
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
                    type: 'text',
                    component: 'ClientCartIndexTextComponent',
                },
                {
                    key: 'total_sum',
                    title: 'Сумма',
                    type: 'text',
                    component: 'ClientCartIndexTextComponent',
                },
            ],
        }
    }
}
</script>

<style scoped>

</style>
