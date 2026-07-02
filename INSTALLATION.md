# FoodHub Nepal - Installation & Deployment Guide

## Quick Start Guide

### 1. Database Setup (2 minutes)

```bash
# Open phpMyAdmin
http://localhost/phpmyadmin

# Create new database
- New Database Name: foodhub
- Click "Create"

# Import SQL file
- Select foodhub database
- Click "Import" tab
- Choose file: database/foodhub.sql
- Click "Go"
```

### 2. Configuration (1 minute)

Edit `backend/config.php`:
```php
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");  // Your MySQL password if any
define("DB_NAME", "foodhub");
```

### 3. Test Installation (30 seconds)

Visit these URLs:
- Homepage: `http://localhost/CollegeProject/FoodHubNepal/foodhub/home-complete.html`
- API Test: `http://localhost/CollegeProject/FoodHubNepal/api/restaurants.php`

---

## 📁 File Organization

```
FoodHubNepal/
│
├── foodhub/                          # Frontend pages
│   ├── home-complete.html           # Homepage
│   ├── login.html                   # Login page
│   ├── signup-complete.html         # Signup page
│   ├── menu-complete.html           # Menu/Food catalog
│   ├── checkout-complete.html       # Checkout page
│   ├── order_status-complete.html   # Order tracking
│   ├── profile-complete.html        # User profile
│   └── navbar.html                  # Shared navbar
│
├── api/                             # Backend API endpoints
│   ├── login.php
│   ├── signup.php
│   ├── logout.php
│   ├── session.php
│   ├── profile.php
│   ├── cart.php
│   ├── food.php
│   ├── restaurants.php
│   ├── order.php
│   ├── orders.php
│   ├── track.php
│   ├── search.php
│   └── reviews.php
│
├── admin/                           # Admin panel
│   ├── login.html                   # (To be created)
│   ├── dashboard.html               # (To be created)
│   └── api/
│       ├── login.php                # Admin authentication
│       └── dashboard.php            # Admin stats
│
├── backend/                         # Backend utilities
│   ├── config.php                   # Configuration
│   ├── pdo_conn.php                 # Database connection
│   ├── cors.php                     # CORS headers
│   └── require_login.php            # Session check
│
├── assets/
│   ├── css/                         # CSS files
│   └── js/
│       ├── foodhub-api.js          # JavaScript utilities
│       ├── db.js                    # Database operations
│       └── shared-navbar-loader.js  # Navbar loader
│
├── database/
│   └── foodhub.sql                  # Database schema
│
├── images/                          # Images directory
│   └── logo1.jpg
│
└── README.md                        # Documentation
```

---

## 🔑 Test Credentials

### User Account
- **Email:** john@example.com
- **Password:** password

### Admin Account
- **Email:** admin@foodhub.com
- **Password:** password

### Test Restaurant IDs
1. The Pizza Palace (ID: 1)
2. Momo House (ID: 2)
3. Burger Station (ID: 3)
4. Biryani King (ID: 4)

---

## 🌐 API Testing with cURL

### Login
```bash
curl -X POST http://localhost/CollegeProject/FoodHubNepal/api/login.php \
  -d "email=john@example.com&password=password"
```

### Get Restaurants
```bash
curl http://localhost/CollegeProject/FoodHubNepal/api/restaurants.php
```

### Search Foods
```bash
curl "http://localhost/CollegeProject/FoodHubNepal/api/search.php?q=pizza"
```

### Get Foods by Restaurant
```bash
curl "http://localhost/CollegeProject/FoodHubNepal/api/food.php?restaurant_id=1"
```

---

## 🎯 User Flow

### 1. User Registration
```
Homepage → Sign Up → Fill Form → API: /api/signup.php → Login Auto
```

### 2. Browse & Order
```
Home → Select Restaurant → Browse Menu → Add to Cart → Checkout
```

### 3. Checkout Flow
```
Cart Items → Enter Delivery Details → Select Payment → Place Order → Order ID
```

### 4. Track Order
```
Order Page → Real-time Status Updates → Delivery Confirmation
```

---

## 🔧 Common Issues & Solutions

### Issue 1: "Cannot connect to database"
```
Solution:
1. Check MySQL is running
2. Verify credentials in backend/config.php
3. Ensure database "foodhub" exists
4. Check database user has privileges
```

### Issue 2: "API returns 404"
```
Solution:
1. Check file path is correct
2. Verify URL structure
3. Check if file exists in /api/ directory
4. Verify PHP is enabled
```

### Issue 3: "Login not working"
```
Solution:
1. Check session is being saved
2. Verify password hashing works
3. Check browser cookies are enabled
4. Test with test credentials first
```

### Issue 4: "Order not saving"
```
Solution:
1. Verify user is logged in
2. Check cart has items
3. Verify restaurant ID is correct
4. Check orders table exists
5. Review error logs
```

---

## 🚀 Performance Optimization

### Database Optimization
```sql
-- Add indexes for faster queries
CREATE INDEX idx_user_email ON users(email_id);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_food_restaurant ON foods(restaurant_id);
CREATE INDEX idx_order_status ON orders(order_status);
```

### Frontend Optimization
1. Use local JavaScript caching
2. Implement lazy loading for images
3. Minify CSS and JavaScript
4. Enable GZIP compression

### Backend Optimization
1. Use query caching
2. Implement pagination
3. Optimize database queries
4. Use persistent connections

---

## 🔐 Security Checklist

- ✅ Use HTTPS in production
- ✅ Hash all passwords with bcrypt
- ✅ Use prepared statements
- ✅ Validate all inputs
- ✅ Set secure session cookies
- ✅ Implement CORS properly
- ✅ Rate limiting on APIs
- ✅ Regular security audits

---

## 📊 Database Backup

### Backup Database
```bash
# Using mysqldump
mysqldump -u root -p foodhub > foodhub_backup.sql

# From phpMyAdmin
- Select database
- Export
- Choose SQL format
- Click Export
```

### Restore Database
```bash
# Using MySQL command line
mysql -u root -p foodhub < foodhub_backup.sql

# Using phpMyAdmin
- Select database
- Import tab
- Choose backup file
- Click Go
```

---

## 🎨 Customization Guide

### Change Primary Color
1. Search for `rgb(31, 102, 52)` in HTML files
2. Replace with your color code
3. Update in all files:
   - navbar.html
   - login.html
   - signup-complete.html
   - checkout-complete.html
   - All other CSS styles

### Add New Restaurant
```sql
INSERT INTO restaurants (name, description, phone, email, address, city, delivery_fee)
VALUES ('Restaurant Name', 'Description', '9800000000', 'email@test.com', 'Address', 'Kathmandu', 50);
```

### Add Menu Items
```sql
INSERT INTO foods (restaurant_id, category_id, name, description, price, image)
VALUES (1, 1, 'Food Name', 'Description', 350, 'image.jpg');
```

---

## 🚢 Deployment to Live Server

### Step 1: Choose Hosting
- Shared Hosting (cPanel)
- VPS (DigitalOcean, Linode)
- Cloud (AWS, Google Cloud, Azure)

### Step 2: Upload Files
```bash
# Using FTP
1. Connect to server
2. Upload all files to public_html/foodhub/
3. Set proper permissions (755 for directories, 644 for files)
```

### Step 3: Configure Database
```bash
1. Create database on live server
2. Import foodhub.sql
3. Update backend/config.php with live credentials
4. Test connection
```

### Step 4: Set up SSL
```bash
# Get Let's Encrypt certificate
1. Enable AutoSSL in cPanel
2. Or manually install certificate
3. Update BASE_URL to use https://
```

### Step 5: Test Live Application
- Visit https://yourdomain.com/foodhub/
- Test all features
- Monitor logs
- Set up monitoring

---

## 📈 Scaling Tips

### For 10,000+ Users
1. Use database replication
2. Implement caching (Redis)
3. Use CDN for static files
4. Load balancing
5. Separate read/write databases

### For 100,000+ Users
1. Microservices architecture
2. Message queues (RabbitMQ)
3. Search engine (Elasticsearch)
4. Mobile app development
5. Analytics platform

---

## 📱 Mobile App Development

### Convert to Mobile
1. Use React Native or Flutter
2. Use existing APIs
3. Add push notifications
4. Implement location services
5. Add in-app payments

### API Considerations
- Add version to endpoints (/api/v1/)
- Implement rate limiting
- Add authentication tokens
- Support offline mode

---

## 📚 Additional Resources

- [PHP Best Practices](https://www.php.net/manual/)
- [MySQL Optimization](https://dev.mysql.com/doc/)
- [RESTful API Design](https://restfulapi.net/)
- [Web Security](https://owasp.org/www-project-top-ten/)
- [Performance Optimization](https://web.dev/performance/)

---

## 🎓 Learning Outcomes

By completing this project, you've learned:
1. Full-stack web development
2. Database design and optimization
3. API development with PHP
4. Frontend development with HTML/CSS/JS
5. Security best practices
6. User authentication
7. Payment processing (foundation)
8. Deployment and maintenance

---

## 📞 Support & Maintenance

### Regular Maintenance
- Weekly: Check error logs
- Monthly: Update dependencies
- Quarterly: Security audit
- Annually: Full system review

### Monitoring
- Set up error logging
- Monitor database performance
- Track user analytics
- Monitor server resources

---

**Last Updated:** July 2026
**Version:** 1.0.0
**Status:** Production Ready
