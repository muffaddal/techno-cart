<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ProductModal from '@/Components/ProductModal.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({
    products: Array,
});

const selectedProduct = ref(null);
const showModal = ref(false);

const openProductModal = (product) => {
    selectedProduct.value = product;
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedProduct.value = null;
};

const addToCart = (product) => {
    router.post('/cart', {
        product_id: product.id,
        quantity: 1,
    });
};
</script>

<template>
    <Head title="Products" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div
                                v-for="product in products"
                                :key="product.id"
                                class="border rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition-shadow"
                            >
                                <img
                                    :src="product.image_url"
                                    :alt="product.name"
                                    @click="openProductModal(product)"
                                    class="w-full h-48 object-cover cursor-pointer hover:opacity-90 transition-opacity"
                                />
                                <div class="p-4">
                                    <h3
                                        @click="openProductModal(product)"
                                        class="font-semibold text-lg text-gray-800 mb-2 cursor-pointer hover:text-indigo-600 transition-colors"
                                    >
                                        {{ product.name }}
                                    </h3>
                                    <p class="text-gray-600 text-sm mb-3 line-clamp-2">
                                        {{ product.description }}
                                    </p>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-2xl font-bold text-gray-900">
                                            ${{ product.price }}
                                        </span>
                                        <span
                                            :class="{
                                                'text-red-600': product.stock_quantity <= 1,
                                                'text-green-600': product.stock_quantity > 10,
                                                'text-yellow-600':
                                                    product.stock_quantity > 1 &&
                                                    product.stock_quantity <= 10,
                                            }"
                                            class="text-sm font-medium"
                                        >
                                            {{ product.stock_quantity > 0
                                                ? `${product.stock_quantity} in stock`
                                                : 'Out of stock'
                                            }}
                                        </span>
                                    </div>
                                    <button
                                        @click="addToCart(product)"
                                        :disabled="product.stock_quantity === 0"
                                        class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 text-white font-semibold py-2 px-4 rounded-lg transition-colors"
                                    >
                                        {{ product.stock_quantity > 0 ? 'Add to Cart' : 'Out of Stock' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div v-if="products.length === 0" class="text-center py-12">
                            <p class="text-gray-500 text-lg">No products available at the moment.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Modal -->
        <ProductModal
            :product="selectedProduct"
            :show="showModal"
            @close="closeModal"
        />
    </AuthenticatedLayout>
</template>
