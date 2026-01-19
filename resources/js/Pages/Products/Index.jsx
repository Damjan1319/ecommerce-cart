import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';
import { router } from '@inertiajs/react';

/**
 * Komponenta za prikaz liste proizvoda
 * 
 * Prikazuje sve proizvode sa mogućnošću dodavanja u korpu.
 * Koristi API pozive za učitavanje proizvoda i dodavanje u korpu.
 */
export default function Products({ auth }) {
    const [products, setProducts] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [addingToCart, setAddingToCart] = useState({});

    /**
     * Učitava proizvode sa API-ja
     */
    useEffect(() => {
        loadProducts();
    }, []);

    /**
     * Učitava listu proizvoda
     */
    const loadProducts = async () => {
        try {
            setLoading(true);
            const response = await axios.get('/api/products');
            setProducts(response.data.data.data || []);
            setError(null);
        } catch (err) {
            setError('Greška pri učitavanju proizvoda.');
            console.error(err);
        } finally {
            setLoading(false);
        }
    };

    /**
     * Dodaje proizvod u korpu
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
            
            // Preusmeravanje na korpu nakon uspešnog dodavanja
            router.visit('/cart');
        } catch (err) {
            alert(err.response?.data?.message || 'Greška pri dodavanju proizvoda u korpu.');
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
                    Proizvodi
                </h2>
            }
        >
            <Head title="Proizvodi" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {loading && (
                        <div className="text-center py-12">
                            <p className="text-gray-500">Učitavanje proizvoda...</p>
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
                                                {parseFloat(product.price).toFixed(2)} RSD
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
                                                    ? `Na stanju: ${product.stock_quantity}`
                                                    : 'Nema na stanju'}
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
                                                ? 'Dodavanje...'
                                                : product.stock_quantity === 0
                                                ? 'Nema na stanju'
                                                : 'Dodaj u korpu'}
                                        </button>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}

                    {!loading && !error && products.length === 0 && (
                        <div className="text-center py-12">
                            <p className="text-gray-500">Nema dostupnih proizvoda.</p>
                        </div>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
