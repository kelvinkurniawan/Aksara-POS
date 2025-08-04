import { Head } from '@inertiajs/react';
import { useRef } from 'react';

export default function Receipt({ sale }) {
    const printRef = useRef(null);

    const handlePrint = () => {
        const printContent = printRef.current;
        const printWindow = window.open('', '', 'width=800,height=600');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Receipt - ${sale.invoice_number}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .receipt { max-width: 300px; margin: 0 auto; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
                        .item { display: flex; justify-content: space-between; margin: 5px 0; }
                        .total { font-weight: bold; }
                        .text-center { text-align: center; }
                        .text-right { text-align: right; }
                    </style>
                </head>
                <body>
                    ${printContent.innerHTML}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
        printWindow.close();
    };

    return (
        <div className="min-h-screen bg-gray-100 py-8">
            <Head title={`Receipt - ${sale.invoice_number}`} />
            
            <div className="max-w-md mx-auto bg-white shadow-lg rounded-lg overflow-hidden">
                <div ref={printRef} className="p-6">
                    {/* Header */}
                    <div className="text-center mb-6">
                        <h1 className="text-2xl font-bold text-gray-900">AksaraPos</h1>
                        <p className="text-sm text-gray-600">Point of Sale System</p>
                        <div className="border-b border-dashed border-gray-300 my-4"></div>
                    </div>

                    {/* Sale Info */}
                    <div className="mb-6 text-sm">
                        <div className="flex justify-between mb-1">
                            <span>Invoice:</span>
                            <span className="font-medium">{sale.invoice_number}</span>
                        </div>
                        <div className="flex justify-between mb-1">
                            <span>Date:</span>
                            <span>{new Date(sale.created_at).toLocaleString('id-ID')}</span>
                        </div>
                        <div className="flex justify-between mb-1">
                            <span>Cashier:</span>
                            <span>{sale.user.name}</span>
                        </div>
                        {sale.customer_name && (
                            <div className="flex justify-between mb-1">
                                <span>Customer:</span>
                                <span>{sale.customer_name}</span>
                            </div>
                        )}
                        <div className="border-b border-dashed border-gray-300 my-4"></div>
                    </div>

                    {/* Items */}
                    <div className="mb-6">
                        {sale.sale_items.map((item, index) => (
                            <div key={index} className="mb-3">
                                <div className="flex justify-between items-start">
                                    <div className="flex-1">
                                        <div className="font-medium text-sm">{item.product_name}</div>
                                        <div className="text-xs text-gray-500">SKU: {item.product_sku}</div>
                                    </div>
                                </div>
                                <div className="flex justify-between text-sm mt-1">
                                    <span>
                                        {item.quantity} x Rp {parseInt(item.unit_price).toLocaleString('id-ID')}
                                    </span>
                                    <span className="font-medium">
                                        Rp {parseInt(item.total_price).toLocaleString('id-ID')}
                                    </span>
                                </div>
                            </div>
                        ))}
                        <div className="border-b border-dashed border-gray-300 my-4"></div>
                    </div>

                    {/* Totals */}
                    <div className="space-y-1 text-sm mb-6">
                        <div className="flex justify-between">
                            <span>Subtotal:</span>
                            <span>Rp {parseInt(sale.subtotal).toLocaleString('id-ID')}</span>
                        </div>
                        <div className="flex justify-between">
                            <span>Tax (11%):</span>
                            <span>Rp {parseInt(sale.tax_amount).toLocaleString('id-ID')}</span>
                        </div>
                        {sale.discount_amount > 0 && (
                            <div className="flex justify-between text-red-600">
                                <span>Discount:</span>
                                <span>-Rp {parseInt(sale.discount_amount).toLocaleString('id-ID')}</span>
                            </div>
                        )}
                        <div className="border-b border-gray-300 my-2"></div>
                        <div className="flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span>Rp {parseInt(sale.total_amount).toLocaleString('id-ID')}</span>
                        </div>
                    </div>

                    {/* Payment */}
                    <div className="space-y-1 text-sm mb-6">
                        <div className="flex justify-between">
                            <span>Payment Method:</span>
                            <span className="capitalize">{sale.payment_method}</span>
                        </div>
                        <div className="flex justify-between">
                            <span>Paid:</span>
                            <span>Rp {parseInt(sale.paid_amount).toLocaleString('id-ID')}</span>
                        </div>
                        <div className="flex justify-between">
                            <span>Change:</span>
                            <span>Rp {parseInt(sale.change_amount).toLocaleString('id-ID')}</span>
                        </div>
                    </div>

                    {/* Footer */}
                    <div className="text-center text-xs text-gray-500">
                        <div className="border-b border-dashed border-gray-300 my-4"></div>
                        <p>Thank you for your purchase!</p>
                        <p>Visit us again soon</p>
                        <div className="mt-4">
                            <p>Powered by AksaraPos</p>
                        </div>
                    </div>
                </div>

                {/* Action Buttons */}
                <div className="bg-gray-50 px-6 py-4 flex space-x-3">
                    <button
                        onClick={handlePrint}
                        className="flex-1 btn btn-primary"
                    >
                        Print Receipt
                    </button>
                    <button
                        onClick={() => window.close()}
                        className="flex-1 btn btn-secondary"
                    >
                        Close
                    </button>
                </div>
            </div>
        </div>
    );
}
