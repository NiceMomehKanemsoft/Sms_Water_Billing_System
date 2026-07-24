# SMS-Based Water Billing System

A complete water billing management system with SMS notifications built using PHP, MySQL, Bootstrap, and JavaScript.

## Features

- **Admin Dashboard** with statistics and charts
- **Customer Management** - Add, view, and manage customers
- **Meter Management** - Track water meters and their status
- **Meter Readings** - Record daily/monthly meter readings
- **Automatic Bill Generation** - Calculate consumption and generate bills
- **SMS Notifications** - Send bill reminders via SMS
- **Payment Tracking** - Mark bills as paid/unpaid
- **Reports & Analytics** - Revenue reports and consumption analysis
- **Responsive Design** - Works on desktop and mobile devices

## Installation

1. **Setup XAMPP**
   - Install XAMPP and start Apache and MySQL services
   - Access phpMyAdmin at `http://localhost/phpmyadmin`

2. **Create Database**
   - Import the `database.sql` file in phpMyAdmin
   - This will create the database and sample data

3. **Configure SMS API** (Optional)
   - Edit `config.php` and add your Twilio credentials
   - Replace the demo SMS function with actual API calls

4. **Access the System**
   - Navigate to `http://localhost/dashboard/sms_water_billing_system`
   - Login with: **Username:** admin, **Password:** admin123

## File Structure

```
sms_water_billing_system/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── includes/
│   ├── header.php
│   └── footer.php
├── config.php
├── login.php
├── dashboard.php
├── customers.php
├── meters.php
├── readings.php
├── bills.php
├── sms.php
├── reports.php
├── logout.php
├── cron_generate_bills.php
├── database.sql
└── README.md
```

## Database Tables

- **admin_users** - Admin login credentials
- **customers** - Customer information
- **meters** - Water meter details
- **meter_readings** - Daily meter readings
- **bills** - Generated bills and payment status
- **sms_logs** - SMS sending history

## Usage

### Adding Customers
1. Go to **Customers** page
2. Fill in customer details (Account Number, Name, Phone, Address)
3. Click "Add Customer"

### Installing Meters
1. Go to **Meters** page
2. Select customer and enter meter details
3. Set installation date and status

### Recording Readings
1. Go to **Meter Readings** page
2. Select meter and enter reading value
3. System prevents duplicate readings for same date

### Generating Bills
1. Go to **Bills** page
2. Set billing period (start and end dates)
3. Click "Generate Bills" - system calculates consumption automatically
4. Bills are calculated at ₦50 per cubic meter

### Sending SMS
1. Go to **Send SMS** page
2. Use quick SMS for unpaid bills or send custom messages
3. All SMS activity is logged in the system

### Viewing Reports
1. Go to **Reports** page
2. Set date range for analysis
3. View revenue trends, top consumers, and payment statistics

## Automatic Bill Generation

Use the `cron_generate_bills.php` script to automatically generate monthly bills:

**Windows Task Scheduler:**
```
php "C:\xampp\htdocs\dashboard\sms_water_billing_system\cron_generate_bills.php"
```

**Linux Cron Job:**
```
0 1 1 * * php /path/to/cron_generate_bills.php
```

## Customization

### Changing Unit Price
Edit `config.php` and modify the `UNIT_PRICE` constant.

### SMS Integration
Replace the demo SMS function in `sms.php` with actual Twilio API calls:

```php
function sendSMS($phone, $message) {
    $twilio = new Twilio\Rest\Client(TWILIO_SID, TWILIO_TOKEN);
    
    try {
        $twilio->messages->create($phone, [
            'from' => TWILIO_FROM,
            'body' => $message
        ]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}
```

### Styling
Modify `assets/css/style.css` to change colors, fonts, or layout. The system uses:
- **Primary Color:** #1565c0 (Deep Blue)
- **Secondary Color:** #64b5f6 (Light Blue)
- **Success Color:** #43a047 (Green)
- **Font:** Montserrat (Google Fonts)

## Security Features

- Password hashing using PHP's `password_hash()`
- PDO prepared statements to prevent SQL injection
- Session-based authentication
- Input validation and sanitization

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## License

This project is open source and available under the MIT License.

## Support

For issues or questions, please check the code comments or modify as needed for your specific requirements.