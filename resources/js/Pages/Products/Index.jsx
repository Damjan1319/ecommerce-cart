import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import { router } from '@inertiajs/react';
import Toast from '@/Components/Toast';

/**
 * Product List Component
 * 
 * Displays all products with the ability to add to cart.
 * Uses API calls to load products and add to cart.
 */
export default function Products({ auth }) {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [addingToCart, setAddingToCart] = useState({});
    const [toast, setToast] = useState({ show: false, message: '', type: 'info' });

    /**
     * Loads products from API
     */
    useEffect(() => {
        loadProducts();
    }, []);

    /**
     * Loads product list
     */
    const loadProducts = async () => {
        try {
            setLoading(true);
            const response = await axios.get('/api/products');
            setProducts(response.data.data.data || []);
            setError(null);
        } catch (err) {
            setError('Error loading products.');
            console.error(err);
        } finally {
            setLoading(false);
        }
    };

    /**
     * Adds product to cart
     */
    const addToCart = async (productId) => {
        try {
            setAddingToCart({ ...addingToCart, [productId]: true });
            await axios.post('/api/cart', {
                product_id: productId,
                quantity: 1,
            }, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
            });
            
            setToast({ show: true, message: 'Product added to cart successfully!', type: 'success' });
            
            // Redirect to cart after successful addition
            setTimeout(() => {
                router.visit('/cart');
            }, 1000);
        } catch (err) {
            setToast({ show: true, message: err.response?.data?.message || 'Error adding product to cart.', type: 'error' });
            console.error(err);
        } finally {
            setAddingToCart({ ...addingToCart, [productId]: false });
        }
    };

    return (
        <AuthenticatedLayout
            auth={auth}
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Products
                </h2>
            }
        >
            <Head title="Products" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {loading && (
                        <div className="text-center py-12">
                            <p className="text-gray-500">Loading products...</p>
                        </div>
                    )}

                    {error && (
                        <div className="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                            {error}
                        </div>
                    )}

                    {!loading && !error && (
                        <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                            {products.map((product) => (
                                <div
                                    key={product.id}
                                    className="overflow-hidden rounded-lg bg-white shadow-md transition-shadow hover:shadow-lg"
                                >
                                    <div className="p-6">
                                        <h3 className="text-lg font-semibold text-gray-900 mb-2">
                                            {product.name}
                                        </h3>
                                        
                                        {product.description && (
                                            <p className="text-sm text-gray-600 mb-4 line-clamp-2">
                                                {product.description}
                                            </p>
                                        )}

                                        <div className="flex items-center justify-between mb-4">
                                            <span className="text-2xl font-bold text-blue-600">
                                                ${parseFloat(product.price).toFixed(2)}
                                            </span>
                                            <span
                                                className={`text-sm font-medium ${
                                                    product.stock_quantity > 5
                                                        ? 'text-green-600'
                                                        : product.stock_quantity > 0
                                                        ? 'text-yellow-600'
                                                        : 'text-red-600'
                                                }`}
                                            >
                                                {product.stock_quantity > 0
                                                    ? `In stock: ${product.stock_quantity}`
                                                    : 'Out of stock'}
                                            </span>
                                        </div>

                                        <button
                                            onClick={() => addToCart(product.id)}
                                            disabled={
                                                product.stock_quantity === 0 ||
                                                addingToCart[product.id]
                                            }
                                            className={`w-full rounded-md px-4 py-2 text-sm font-medium text-white transition-colors ${
                                                product.stock_quantity === 0
                                                    ? 'bg-gray-400 cursor-not-allowed'
                                                    : addingToCart[product.id]
                                                    ? 'bg-blue-400 cursor-wait'
                                                    : 'bg-blue-600 hover:bg-blue-700'
                                            }`}
                                        >
                                            {addingToCart[product.id]
                                                ? 'Adding...'
                                                : product.stock_quantity === 0
                                                ? 'Out of stock'
                                                : 'Add to Cart'}
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}

                    {!loading && !error && products.length === 0 && (
                        <div className="text-center py-12">
                            <p className="text-gray-500">No products available.</p>
                        </div>
                    )}
                </div>
            </div>

            {/* Toast Notification */}
            {toast.show && (
                <Toast
                    message={toast.message}
                    type={toast.type}
                    onClose={() => setToast({ show: false, message: '', type: 'info' })}
                />
            )}
        </AuthenticatedLayout>
    );
}
