import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link } from '@inertiajs/react';
import { CurrencyDollarIcon, ShoppingCartIcon, ChartBarIcon, CogIcon } from '@heroicons/react/24/outline';

export default function Dashboard({ auth, stats = {} }) {
    const quickActions = [
        {
            name: 'Mulai POS',
            href: '/pos',
            icon: ShoppingCartIcon,
            color: 'bg-blue-500 hover:bg-blue-600',
            description: 'Buka aplikasi Point of Sale'
        },
        {
            name: 'Laporan',
            href: '/reports',
            icon: ChartBarIcon,
            color: 'bg-green-500 hover:bg-green-600',
            description: 'Lihat laporan penjualan'
        },
        {
            name: 'Kas Register',
            href: '/cash-register',
            icon: CurrencyDollarIcon,
            color: 'bg-yellow-500 hover:bg-yellow-600',
            description: 'Kelola kas harian'
        },
        {
            name: 'Pengaturan',
            href: '/settings',
            icon: CogIcon,
            color: 'bg-gray-500 hover:bg-gray-600',
            description: 'Atur aplikasi'
        }
    ];

    const statCards = [
        {
            title: 'Penjualan Hari Ini',
            value: stats.todaySales || 0,
            format: 'currency',
            color: 'text-green-600'
        },
        {
            title: 'Transaksi Hari Ini',
            value: stats.todayTransactions || 0,
            format: 'number',
            color: 'text-blue-600'
        },
        {
            title: 'Produk Tersedia',
            value: stats.availableProducts || 0,
            format: 'number',
            color: 'text-purple-600'
        },
        {
            title: 'Stok Menipis',
            value: stats.lowStockProducts || 0,
            format: 'number',
            color: 'text-red-600'
        }
    ];

    const formatValue = (value, format) => {
        if (format === 'currency') {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR'
            }).format(value);
        }
        return value.toLocaleString('id-ID');
    };

    return (
        <AuthenticatedLayout
            user={auth.user}
            header={<h2 className="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>}
        >
            <Head title="Dashboard" />

            <div className="py-6">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    {/* Welcome Section */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div className="p-6">
                            <h3 className="text-lg font-medium text-gray-900 mb-2">
                                Selamat datang, {auth.user.name}!
                            </h3>
                            <p className="text-sm text-gray-600">
                                Kelola bisnis Anda dengan mudah menggunakan sistem POS ini.
                            </p>
                        </div>
                    </div>

                    {/* Quick Actions */}
                    <div className="mb-6">
                        <h3 className="text-lg font-medium text-gray-900 mb-4">Aksi Cepat</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            {quickActions.map((action) => (
                                <Link
                                    key={action.name}
                                    href={action.href}
                                    className={`${action.color} text-white p-6 rounded-lg shadow-sm transition duration-150 ease-in-out transform hover:scale-105`}
                                >
                                    <div className="flex items-center">
                                        <action.icon className="h-8 w-8 mr-3" />
                                        <div>
                                            <h4 className="text-lg font-semibold">{action.name}</h4>
                                            <p className="text-sm opacity-90">{action.description}</p>
                                        </div>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </div>

                    {/* Statistics */}
                    <div className="mb-6">
                        <h3 className="text-lg font-medium text-gray-900 mb-4">Statistik</h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            {statCards.map((stat) => (
                                <div
                                    key={stat.title}
                                    className="bg-white overflow-hidden shadow-sm rounded-lg p-6"
                                >
                                    <div className="flex items-center">
                                        <div className="flex-1">
                                            <p className="text-sm font-medium text-gray-600">{stat.title}</p>
                                            <p className={`text-2xl font-bold ${stat.color}`}>
                                                {formatValue(stat.value, stat.format)}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Recent Activity */}
                    <div className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div className="p-6">
                            <h3 className="text-lg font-medium text-gray-900 mb-4">Aktivitas Terbaru</h3>
                            <div className="text-center py-8">
                                <p className="text-gray-500">Belum ada aktivitas hari ini</p>
                                <Link 
                                    href="/pos" 
                                    className="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700"
                                >
                                    <ShoppingCartIcon className="h-4 w-4 mr-2" />
                                    Mulai Penjualan
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
