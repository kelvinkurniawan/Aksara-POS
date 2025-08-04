<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

# AksaraPos - Point of Sale System

This is a modern POS (Point of Sale) application built with Laravel, Inertia.js, React, and Tailwind CSS.

## Code Guidelines

1. **Laravel Best Practices**: Follow Laravel conventions and best practices
2. **React Components**: Use functional components with hooks
3. **Tailwind CSS**: Use utility classes for styling, prefer component classes for reusable patterns
4. **Inertia.js**: Use Inertia for SPA-like navigation without API endpoints
5. **Anti-Fraud**: Always create inventory transactions when stock changes
6. **Responsive Design**: Prioritize tablet and mobile responsiveness
7. **User Roles**: Implement proper role-based access control (admin, manager, cashier)

## Features to Implement

- [ ] Complete POS interface with barcode scanning
- [ ] Advanced inventory management with automated tracking
- [ ] Financial reporting with charts and analytics
- [ ] Cash register management with opening/closing procedures
- [ ] User management with role-based permissions
- [ ] Product management with categories and variants
- [ ] Anti-fraud inventory tracking system
- [ ] Caching for performance optimization
- [ ] Receipt printing functionality
- [ ] Backup and restore features

## Database Structure

- Users with roles (admin, manager, cashier)
- Categories and Products with full inventory tracking
- Sales and SaleItems for transaction records
- InventoryTransactions for anti-fraud tracking
- CashRegisters for daily cash management

## UI/UX Guidelines

- Modern, clean design using Tailwind CSS
- Responsive design optimized for tablets
- Fast and intuitive user interface
- Clear navigation and accessibility
- Proper error handling and user feedback
