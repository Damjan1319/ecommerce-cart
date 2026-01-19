import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { useState, useEffect } from 'react';
import axios from 'axios';

/**
 * Komponenta za prikaz korpe
 * 
 * Prikazuje sve stavke u korpi korisnika sa mogućnošću
 * menjanja količine, uklanjanja proizvoda i finalizacije kupovine.
 */
export default function Cart({ auth }) {
    const [cart, setCart] = useState({ items: [], total: 0, items_count: 0 });
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const [updating, setUpdating] = useState({});
    const [checkingOut, setCheckingOut] = useState(false);

    /**
     * Učitava korpu sa API-ja
     */
    useEffect(() => {
        loadCart();
    }, []);

    /**
     * Učitava korpu korisnika
     */
    const loadCart = async () => {
        try {
            setLoading(true);
            const response = await axios.get('/api/cart', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
            });
            setCart(response.data.data);
            setError(null);
        } catch (err) {
            setError('Greška pri učitavanju korpe.');
            console.error(err);
        } finally {
            setLoading(false);
        }
    };

    /**
     * Ažurira količinu proizvoda u korpi
     */
    const updateQuantity = async (itemId, newQuantity) => {
        if (newQuantity < 1) {
            return;
        }

        try {
            setUpdating({ ...updating, [itemId]: true });
            await axios.put(
                `/api/cart/${itemId}`,
                { quantity: newQuantity },
                {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    },
                }
            );
            await loadCart();
        } catch (err) {
            alert(err.response?.data?.message || 'Greška pri ažuriranju količine.');
            console.error(err);
        } finally {
            setUpdating({ ...updating, [itemId]: false });
        }
    };

    /**
     * Uklanja proizvod iz korpe
     */
    const removeFromCart = async (itemId) => {
        if (!confirm('Da li ste sigurni da želite da uklonite ovaj proizvod iz korpe?')) {
            return;
        }

        try {
            await axios.delete(`/api/cart/${itemId}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
            });
            await loadCart();
        } catch (err) {
            alert(err.response?.data?.message || 'Greška pri uklanjanju proizvoda.');
            console.error(err);
        }
    };

    /**
     * Finalizira kupovinu
     */
    const checkout = async () => {
        if (!confirm('Da li ste sigurni da želite da finalizirate kupovinu?')) {
            return;
        }

        try {
            setCheckingOut(true);
            const response = await axios.post(
                '/api/cart/checkout',
                {},
                {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    },
                }
            );
            alert('Kupovina je uspešno završena!');
            await loadCart();
        } catch (err) {
            alert(err.response?.data?.message || 'Greška pri finalizaciji kupovine.');
            console.error(err);
        } finally {
            setCheckingOut(false);
        }
    };

    return (
        <AuthenticatedLayout
            auth={auth}
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Korpa
                </h2>
            }
        >
            <Head title="Korpa" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {loading && (
                        <div className="text-center py-12">
                            <p className="text-gray-500">Učitavanje korpe...</p>
                        </div>
                    )}

                    {error && (
                        <div className="mb-4 rounded-lg bg-red-100 p-4 text-red-700">
                            {error}
                        </div>
                    )}

                    {!loading && !error && (
                        <>
                            {cart.items.length === 0 ? (
                                <div className="rounded-lg bg-white p-8 text-center shadow-sm">
                                    <p className="text-gray-500 mb-4">Vaša korpa je prazna.</p>
                                    <a
                                        href="/products"
                                        className="inline-block rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                                    >
                                        Pregledaj proizvode
                                    </a>
                                </div>
                            ) : (
                                <div className="space-y-6">
                                    <div className="overflow-hidden rounded-lg bg-white shadow-sm">
                                        <div className="px-6 py-4 border-b border-gray-200">
                                            <h3 className="text-lg font-semibold text-gray-900">
                                                Stavke u korpi ({cart.items_count})
                                            </h3>
                                        </div>

                                        <div className="divide-y divide-gray-200">
                                            {cart.items.map((item) => (
                                                <div
                                                    key={item.id}
                                                    className="p-6 flex items-center justify-between"
                                                >
                                                    <div className="flex-1">
                                                        <h4 className="text-lg font-medium text-gray-900">
                                                            {item.product.name}
                                                        </h4>
                                                        <p className="text-sm text-gray-500 mt-1">
                                                            {parseFloat(item.product.price).toFixed(2)} RSD
                                                        </p>
                                                    </div>

                                                    <div className="flex items-center space-x-4">
                                                        <div className="flex items-center space-x-2">
                                                            <button
                                                                onClick={() =>
                                                                    updateQuantity(
                                                                        item.id,
                                                                        item.quantity - 1
                                                                    )
                                                                }
                                                                disabled={updating[item.id]}
                                                                className="rounded-md border border-gray-300 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
                                                            >
                                                                -
                                                            </button>
                                                            <span className="w-12 text-center text-sm font-medium">
                                                                {updating[item.id] ? '...' : item.quantity}
                                                            </span>
                                                            <button
                                                                onClick={() =>
                                                                    updateQuantity(
                                                                        item.id,
                                                                        item.quantity + 1
                                                                    )
                                                                }
                                                                disabled={updating[item.id]}
                                                                className="rounded-md border border-gray-300 px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50"
                                                            >
                                                                +
                                                            </button>
                                                        </div>

                                                        <div className="w-32 text-right">
                                                            <p className="text-lg font-semibold text-gray-900">
                                                                {(
                                                                    item.quantity *
                                                                    parseFloat(item.product.price)
                                                                ).toFixed(2)}{' '}
                                                                RSD
                                                            </p>
                                                        </div>

                                                        <button
                                                            onClick={() => removeFromCart(item.id)}
                                                            className="ml-4 text-red-600 hover:text-red-800"
                                                        >
                                                            <svg
                                                                className="h-5 w-5"
                                                                fill="none"
                                                                stroke="currentColor"
                                                                viewBox="0 0 24 24"
                                                            >
                                                                <path
                                                                    strokeLinecap="round"
                                                                    strokeLinejoin="round"
                                                                    strokeWidth={2}
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                                                />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </div>
                                            ))}
                                        </div>

                                        <div className="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                            <div className="flex items-center justify-between">
                                                <span className="text-lg font-semibold text-gray-900">
                                                    Ukupno:
                                                </span>
                                                <span className="text-2xl font-bold text-blue-600">
                                                    {parseFloat(cart.total).toFixed(2)} RSD
                                                </span>
                                            </div>

                                            <button
                                                onClick={checkout}
                                                disabled={checkingOut}
                                                className={`mt-4 w-full rounded-md px-4 py-3 text-sm font-medium text-white transition-colors ${
                                                    checkingOut
                                                        ? 'bg-blue-400 cursor-wait'
                                                        : 'bg-green-600 hover:bg-green-700'
                                                }`}
                                            >
                                                {checkingOut
                                                    ? 'Finaliziranje kupovine...'
                                                    : 'Finaliziraj kupovinu'}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            )}
                        </>
                    )}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
