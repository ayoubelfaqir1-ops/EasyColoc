# EasyColoc Dashboard UI

A modern SaaS dashboard UI for the EasyColoc colocation management platform.

## Features

### 🎨 Design System
- **Modern SaaS Aesthetic** - Clean, professional design similar to Stripe/Linear/Notion
- **Responsive Design** - Desktop-first with mobile/tablet support
- **Dark Mode** - Complete dark theme with toggle switch
- **Component-Based** - Reusable UI components throughout

### 📊 User Dashboard
- **KPI Cards** - Total colocations, expenses, balances with trend indicators
- **Recent Expenses Table** - Modern table with status badges and hover effects
- **Balance Summary** - Roommate balance cards showing who owes whom
- **Interactive Elements** - Smooth animations and transitions

### 🛡️ Admin Dashboard
- **System Overview** - Total users, colocations, transactions, revenue
- **Analytics Section** - Chart placeholders for data visualization
- **User Management** - User table with role badges and status toggles
- **Colocation Management** - Admin controls for managing colocations

### 🧩 UI Components
- **Sidebar Navigation** - Fixed sidebar with role-based navigation
- **Top Navbar** - Search, notifications, dark mode toggle, user dropdown
- **Modal System** - Reusable modal components
- **Alert System** - Dismissible notification alerts
- **Status Badges** - Color-coded status indicators
- **Role Badges** - Visual role indicators

## File Structure

```
resources/views/
├── layouts/
│   └── dashboard.blade.php          # Main dashboard layout
├── components/
│   ├── sidebar.blade.php            # Sidebar navigation
│   ├── navbar.blade.php             # Top navigation
│   ├── ui-modal.blade.php           # Modal component
│   └── ui-alert.blade.php           # Alert component
├── dashboard/
│   ├── user.blade.php              # User dashboard
│   └── admin.blade.php             # Admin dashboard
└── demo.blade.php                  # Demo page
```

## Routes

### Public Routes
- `/` - Welcome page
- `/demo` - Demo page (no auth required)

### Authenticated Routes
- `/dashboard` - User dashboard
- `/colocations` - User colocations
- `/expenses` - User expenses
- `/balances` - User balances
- `/payments` - User payments
- `/reputation` - User reputation
- `/profile` - User profile
- `/profile/settings` - User settings

### Admin Routes (requires admin role)
- `/admin/dashboard` - Admin dashboard
- `/admin/users` - User management
- `/admin/colocations` - Colocation management
- `/admin/analytics` - System analytics
- `/admin/reports` - Reports
- `/admin/roles` - Roles & permissions
- `/admin/logs` - System logs

## Usage

### 1. Access the Demo
Visit `/demo` to see the dashboard UI without authentication.

### 2. Access Full Dashboard
1. Register/login to the application
2. Navigate to `/easyc/dashboard` for EasyColoc user dashboard
3. Use `/dashboard` or `/home` as fallback routes
4. Admin users can access `/admin/dashboard` for admin dashboard

### 3. Dark Mode
- Toggle dark mode using the switch in the top navbar
- Preference is saved to localStorage
- Respects OS dark mode preference by default

## Customization

### Colors
The primary color is indigo/blue. To change:
- Update CSS variables in `resources/css/app.css`
- Modify badge and button colors accordingly

### Components
All components are reusable:
- Use `<x-ui-modal>` for modals
- Use `<x-ui-alert>` for alerts
- Extend with additional components as needed

## Development

### Build Assets
```bash
npm run build
```

### Development
```bash
npm run dev
```

### Watch for Changes
```bash
npm run watch
```

## Features Implemented

✅ **Base Layout Components**
- Dashboard layout with sidebar and navbar
- Responsive mobile sidebar with overlay
- Dark mode support

✅ **User Dashboard**
- KPI cards with trend indicators
- Recent expenses table with status badges
- Balance summary cards
- Welcome section

✅ **Admin Dashboard**
- System overview KPIs
- User management table
- Colocation management table
- Analytics chart placeholders

✅ **UI Components**
- Modal system
- Alert system
- Status badges
- Role badges
- Loading skeletons

✅ **Responsive Design**
- Mobile-friendly sidebar
- Responsive grids
- Touch-friendly interactions

✅ **Dark Mode**
- Complete dark theme
- Toggle switch animation
- Persistent preferences

✅ **Interactive Features**
- Smooth animations
- Hover effects
- Form validation
- Keyboard shortcuts

## Next Steps

1. **Integration with Backend**
   - Connect to actual Laravel models
   - Implement real data fetching
   - Add API endpoints

2. **Chart Integration**
   - Add Chart.js or similar
   - Implement real-time data
   - Add interactive charts

3. **Advanced Features**
   - Real-time notifications
   - Advanced filtering
   - Export functionality
   - Advanced search

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+

## Performance

- Optimized CSS with custom properties
- Efficient JavaScript with event delegation
- Lazy loading for heavy components
- Minimal external dependencies
