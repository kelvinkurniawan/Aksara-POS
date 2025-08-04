# AksaraPos - Modern Point of Sale System

A comprehensive, modern Point of Sale (POS) application built with Laravel, Inertia.js, React, and Tailwind CSS. Designed specifically for UMKM (Small and Medium Enterprises) with advanced anti-fraud features and complete inventory management.

## 🚀 Features

### Core POS Features
- **Modern POS Interface**: Intuitive tablet-optimized interface for fast transactions
- **Barcode Support**: Quick product scanning and identification
- **Multiple Payment Methods**: Cash, card, transfer, QRIS support
- **Receipt Printing**: Professional receipt generation
- **Customer Management**: Track customer information and purchase history

### Inventory Management
- **Real-time Stock Tracking**: Live inventory updates with every transaction
- **Anti-fraud System**: Complete audit trail of all inventory movements
- **Low Stock Alerts**: Automated notifications for inventory replenishment
- **Product Variants**: Support for different product sizes, colors, and configurations
- **Bulk Operations**: Import/export products and manage inventory in bulk

### Financial Management
- **Daily Cash Management**: Opening and closing cash register procedures
- **Comprehensive Reporting**: Sales, inventory, and financial reports
- **Profit Analysis**: Track profit margins and performance metrics
- **Multi-currency Support**: Handle different currencies and exchange rates

### User Management
- **Role-based Access Control**: Admin, Manager, and Cashier roles
- **User Activity Tracking**: Monitor user actions and login history
- **Secure Authentication**: Laravel Breeze with session management

### Technical Features
- **Responsive Design**: Optimized for tablets, mobile, and desktop
- **Fast Performance**: Caching and optimization for quick responses
- **Data Security**: Encrypted data and secure user sessions
- **Backup System**: Regular data backups and restore functionality

## 🛠️ Technology Stack

- **Backend**: Laravel 10.x (PHP 8.1+)
- **Frontend**: React 18 with Inertia.js
- **Styling**: Tailwind CSS 3.x
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze
- **Icons**: Heroicons
- **Build Tool**: Vite

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- Node.js 18+ and npm
- MySQL 8.0+
- Apache/Nginx web server

## ⚡ Quick Start

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/aksarapos.git
   cd aksarapos
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure database in `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=aksarapos
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seed data**
   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Build frontend assets**
   ```bash
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

Visit `http://localhost:8000` and login with:
- **Admin**: admin@aksarapos.com / password
- **Manager**: manager@aksarapos.com / password  
- **Cashier**: cashier@aksarapos.com / password

## 🎯 Usage

### Daily Operations

1. **Open Cash Register**: Start your day by opening the cash register with initial cash amount
2. **Process Sales**: Use the POS interface to scan products and process transactions
3. **Manage Inventory**: Add new products, update stock levels, and track movements
4. **Generate Reports**: View daily, weekly, and monthly sales and inventory reports
5. **Close Cash Register**: End your day by closing the register and reconciling cash

### Anti-Fraud Features

- **Complete Audit Trail**: Every inventory movement is tracked with user, timestamp, and reason
- **Stock Reconciliation**: Regular stock counts with variance reporting
- **User Activity Logs**: Monitor all user actions and system changes
- **Automated Alerts**: Notifications for unusual activities or discrepancies

## 🔧 Configuration

### Performance Optimization
```bash
# Enable caching for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Backup Configuration
```bash
# Setup automated daily backups
php artisan schedule:run
```

## 📱 Mobile/Tablet Optimization

AksaraPos is specifically designed for tablet use with:
- Touch-friendly interface elements
- Optimized layouts for 10-12 inch tablets
- Fast performance on mid-range hardware
- Offline capability (coming soon)

## 🤝 Contributing

We welcome contributions! Please see our [Contributing Guidelines](CONTRIBUTING.md) for details.

## 📄 License

This project is licensed under the [MIT License](LICENSE).

## 🆘 Support

For support and questions:
- Create an issue on GitHub
- Email: support@aksarapos.com
- Documentation: [docs.aksarapos.com](https://docs.aksarapos.com)

## 🎯 Roadmap

- [ ] Offline mode support
- [ ] Multi-store management
- [ ] Advanced analytics dashboard
- [ ] Mobile app for inventory management
- [ ] API for third-party integrations
- [ ] Subscription management for SaaS deployment

---

Made with ❤️ for Indonesian UMKM businesses

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
