import { useState } from 'react';
import { Head, useForm } from '@inertiajs/react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { CurrencyDollarIcon } from '@heroicons/react/24/outline';

export default function OpenCashRegister() {
    const { data, setData, post, processing, errors } = useForm({
        opening_balance: '',
        opening_notes: '',
    });

    const submit = (e) => {
        e.preventDefault();
        post(route('cash-register.store'));
    };

    return (
        <AuthenticatedLayout
            header={
                <div className="flex items-center">
                    <CurrencyDollarIcon className="h-8 w-8 text-primary-600 mr-3" />
                    <h2 className="font-semibold text-xl text-gray-800 leading-tight">
                        Open Cash Register
                    </h2>
                </div>
            }
        >
            <Head title="Open Cash Register" />

            <div className="py-12">
                <div className="max-w-md mx-auto">
                    <div className="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                        <div className="p-6">
                            <div className="text-center mb-6">
                                <div className="mx-auto w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mb-4">
                                    <CurrencyDollarIcon className="h-8 w-8 text-primary-600" />
                                </div>
                                <h3 className="text-lg font-medium text-gray-900">
                                    Start Your Cash Register
                                </h3>
                                <p className="mt-1 text-sm text-gray-500">
                                    Enter your opening cash amount to begin sales
                                </p>
                            </div>

                            <form onSubmit={submit} className="space-y-6">
                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-2">
                                        Opening Cash Amount
                                    </label>
                                    <div className="relative">
                                        <span className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                            Rp
                                        </span>
                                        <input
                                            type="number"
                                            value={data.opening_balance}
                                            onChange={(e) => setData('opening_balance', e.target.value)}
                                            className="input w-full pl-12"
                                            placeholder="0"
                                            min="0"
                                            step="0.01"
                                            required
                                            autoFocus
                                        />
                                    </div>
                                    {errors.opening_balance && (
                                        <p className="mt-1 text-sm text-red-600">{errors.opening_balance}</p>
                                    )}
                                </div>

                                <div>
                                    <label className="block text-sm font-medium text-gray-700 mb-2">
                                        Notes (Optional)
                                    </label>
                                    <textarea
                                        value={data.opening_notes}
                                        onChange={(e) => setData('opening_notes', e.target.value)}
                                        className="input w-full"
                                        rows="3"
                                        placeholder="Any notes about opening the register..."
                                    />
                                    {errors.opening_notes && (
                                        <p className="mt-1 text-sm text-red-600">{errors.opening_notes}</p>
                                    )}
                                </div>

                                <div className="flex justify-between pt-4">
                                    <a
                                        href="/dashboard"
                                        className="btn btn-secondary"
                                    >
                                        Cancel
                                    </a>
                                    <button
                                        type="submit"
                                        disabled={processing}
                                        className="btn btn-primary"
                                    >
                                        {processing ? 'Opening...' : 'Open Register'}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
