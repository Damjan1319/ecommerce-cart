import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';

/**
 * Dashboard Component
 * 
 * Displays system statistics and notification logs.
 * Shows how notifications work and how everything is tracked.
 */
export default function Dashboard({ stats, notifications, notificationStats }) {
    const getNotificationIcon = (type) => {
        if (type === 'low_stock') {
            return (
                <svg className="h-5 w-5 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            );
        }
        if (type === 'daily_report') {
            return (
                <svg className="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            );
        }
        return null;
    };

    const getStatusBadge = (status) => {
        if (status === 'sent') {
            return (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    Sent
                </span>
            );
        }
        if (status === 'failed') {
            return (
                <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                    Failed
                </span>
            );
        }
        return (
            <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                {status}
            </span>
        );
    };

    return (
        <AuthenticatedLayout
            header={
                <h2 className="text-xl font-semibold leading-tight text-gray-800">
                    Dashboard
                </h2>
            }
        >
            <Head title="Dashboard" />

            <div className="py-12">
                <div className="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    {/* Statistics Cards */}
                    <div className="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                        {/* Total Products */}
                        <div className="overflow-hidden rounded-lg bg-white shadow">
                            <div className="p-5">
                                <div className="flex items-center">
                                    <div className="flex-shrink-0">
                                        <svg className="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                        </svg>
                                    </div>
                                    <div className="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt className="text-sm font-medium text-gray-500 truncate">Total Products</dt>
                                            <dd className="text-lg font-semibold text-gray-900">{stats.total_products}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Low Stock Products */}
                        <div className="overflow-hidden rounded-lg bg-white shadow">
                            <div className="p-5">
                                <div className="flex items-center">
                                    <div className="flex-shrink-0">
                                        <svg className="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        </svg>
                                    </div>
                                    <div className="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt className="text-sm font-medium text-gray-500 truncate">Low Stock</dt>
                                            <dd className="text-lg font-semibold text-yellow-600">{stats.low_stock_products}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Sales Today */}
                        <div className="overflow-hidden rounded-lg bg-white shadow">
                            <div className="p-5">
                                <div className="flex items-center">
                                    <div className="flex-shrink-0">
                                        <svg className="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div className="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt className="text-sm font-medium text-gray-500 truncate">Sales Today</dt>
                                            <dd className="text-lg font-semibold text-gray-900">
                                                ${parseFloat(stats.total_sales_today).toFixed(2)}
                                            </dd>
                                            <dd className="text-xs text-gray-500">{stats.total_sales_count_today} transactions</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Monthly Sales */}
                        <div className="overflow-hidden rounded-lg bg-white shadow">
                            <div className="p-5">
                                <div className="flex items-center">
                                    <div className="flex-shrink-0">
                                        <svg className="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>
                                    <div className="ml-5 w-0 flex-1">
                                        <dl>
                                            <dt className="text-sm font-medium text-gray-500 truncate">Monthly Sales</dt>
                                            <dd className="text-lg font-semibold text-gray-900">
                                                ${parseFloat(stats.total_sales_month).toFixed(2)}
                                            </dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Notification Statistics */}
                    <div className="mb-8 overflow-hidden rounded-lg bg-white shadow">
                        <div className="border-b border-gray-200 bg-gray-50 px-4 py-5 sm:px-6">
                            <h3 className="text-lg font-medium leading-6 text-gray-900">Notification System Overview</h3>
                            <p className="mt-1 text-sm text-gray-500">
                                Track how notifications are sent and logged in the system
                            </p>
                        </div>
                        <div className="px-4 py-5 sm:p-6">
                            <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Total Notifications</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-gray-900">{notificationStats.total_notifications}</dd>
                                </div>
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Sent</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-green-600">{notificationStats.sent_notifications}</dd>
                                </div>
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Failed</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-red-600">{notificationStats.failed_notifications}</dd>
                                </div>
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Low Stock Alerts</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-yellow-600">{notificationStats.low_stock_notifications}</dd>
                                </div>
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Daily Reports</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-blue-600">{notificationStats.daily_report_notifications}</dd>
                                </div>
                                <div>
                                    <dt className="text-sm font-medium text-gray-500">Today</dt>
                                    <dd className="mt-1 text-2xl font-semibold text-gray-900">{notificationStats.notifications_today}</dd>
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Notification Logs */}
                    <div className="overflow-hidden rounded-lg bg-white shadow">
                        <div className="border-b border-gray-200 bg-gray-50 px-4 py-5 sm:px-6">
                            <h3 className="text-lg font-medium leading-6 text-gray-900">Notification Log</h3>
                            <p className="mt-1 text-sm text-gray-500">
                                Recent notifications showing how the system tracks and logs all notification activities
                            </p>
                        </div>
                        <div className="px-4 py-5 sm:p-6">
                            {notifications.length === 0 ? (
                                <div className="text-center py-12">
                                    <svg className="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <h3 className="mt-2 text-sm font-medium text-gray-900">No notifications</h3>
                                    <p className="mt-1 text-sm text-gray-500">
                                        Notifications will appear here when products have low stock or daily reports are sent.
                                    </p>
                                </div>
                            ) : (
                                <div className="space-y-4">
                                    {notifications.map((notification) => (
                                        <div
                                            key={notification.id}
                                            className="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-shadow hover:shadow-md"
                                        >
                                            <div className="p-4 sm:p-6">
                                                <div className="flex items-start justify-between">
                                                    <div className="flex items-start space-x-3 flex-1 min-w-0">
                                                        <div className="flex-shrink-0 mt-1">
                                                            {getNotificationIcon(notification.type)}
                                                        </div>
                                                        <div className="flex-1 min-w-0">
                                                            <div className="flex items-start justify-between gap-4 mb-2">
                                                                <h4 className="text-base font-semibold text-gray-900 break-words">
                                                                    {notification.title}
                                                                </h4>
                                                                <div className="flex-shrink-0">
                                                                    {getStatusBadge(notification.status)}
                                                                </div>
                                                            </div>
                                                            
                                                            <p className="text-sm text-gray-700 mb-3 break-words">
                                                                {notification.message}
                                                            </p>

                                                            {/* Product Information */}
                                                            {notification.product_name && (
                                                                <div className="mb-3 p-3 bg-gray-50 rounded-md border border-gray-200">
                                                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                                        <div>
                                                                            <span className="text-xs font-medium text-gray-500 uppercase tracking-wide">Product</span>
                                                                            <p className="mt-1 text-sm font-semibold text-gray-900">
                                                                                {notification.product_name}
                                                                            </p>
                                                                        </div>
                                                                        {notification.product_stock_quantity !== null && notification.product_stock_quantity !== undefined && (
                                                                            <div>
                                                                                <span className="text-xs font-medium text-gray-500 uppercase tracking-wide">Stock Quantity</span>
                                                                                <p className={`mt-1 text-sm font-bold ${
                                                                                    notification.product_stock_quantity === 0 
                                                                                        ? 'text-red-600' 
                                                                                        : notification.product_stock_quantity <= 5 
                                                                                        ? 'text-yellow-600' 
                                                                                        : 'text-green-600'
                                                                                }`}>
                                                                                    {notification.product_stock_quantity} {notification.product_stock_quantity === 1 ? 'unit' : 'units'}
                                                                                </p>
                                                                            </div>
                                                                        )}
                                                                    </div>
                                                                </div>
                                                            )}

                                                            {/* Report Date */}
                                                            {notification.date && (
                                                                <div className="mb-2">
                                                                    <span className="text-xs font-medium text-gray-500">Report Date: </span>
                                                                    <span className="text-xs text-gray-700 font-semibold">{notification.date}</span>
                                                                </div>
                                                            )}

                                                            {/* Error Message */}
                                                            {notification.error_message && (
                                                                <div className="mt-3 p-3 bg-red-50 border border-red-200 rounded-md">
                                                                    <p className="text-xs font-medium text-red-800 mb-1">Error Details:</p>
                                                                    <p className="text-xs text-red-700 break-words">{notification.error_message}</p>
                                                                </div>
                                                            )}

                                                            {/* Timestamp */}
                                                            <div className="mt-3 pt-3 border-t border-gray-200">
                                                                <div className="flex items-center justify-between">
                                                                    <span className="text-xs text-gray-500">
                                                                        {notification.created_at}
                                                                    </span>
                                                                    <span className="text-xs text-gray-400">
                                                                        {notification.created_at_human}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
