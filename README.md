# Municipality Councillor Website

A comprehensive multilingual website for municipal councillors with PHP backend, MySQL database, and React frontend. Designed for cPanel shared hosting deployment.

## Features

### Frontend (React)
- **Multilingual Support**: Hindi, Marathi, English with language switcher
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Modern UI**: Professional design with smooth animations
- **SEO Optimized**: Proper meta tags and structured data

### Core Pages
- **Home**: Hero slider, stats, quick actions, testimonials
- **Profile**: Comprehensive councillor information
- **Social Work**: Community service activities
- **Development Work**: Infrastructure projects
- **Media/Press**: News, videos, press coverage
- **Gallery**: Photo and video galleries
- **Problem Submission**: Citizen complaint system
- **Contact**: Contact information and forms
- **Membership**: Volunteer registration
- **Jobs Portal**: Employment opportunities

### Backend (PHP + MySQL)
- **RESTful API**: Clean API endpoints for all functionality
- **Secure Authentication**: Admin login system
- **File Upload**: Image and document management
- **Database Integration**: Complete MySQL schema

### Admin Panel
- **Dashboard**: Statistics and recent activity
- **Content Management**: WYSIWYG editor for all content
- **Problem Management**: Track and resolve citizen issues
- **User Management**: Volunteers and job applicants
- **Media Management**: Upload and organize media files
- **Settings**: Configure site settings and social links

## Installation Instructions

### Step 1: cPanel Setup

1. **Database Setup**:
   - Create a new MySQL database in cPanel
   - Create a database user and assign to the database
   - Import the `public/api/database.sql` file via phpMyAdmin

2. **File Upload**:
   - Upload all files to your domain's public_html folder
   - Ensure the `uploads` directory has write permissions (755)

3. **Configuration**:
   - Edit `public/api/config/database.php` with your database credentials
   - Update the database name, username, and password

### Step 2: Frontend Build

```bash
# Install dependencies
npm install

# Build for production
npm run build

# Copy dist files to public_html
```

### Step 3: Admin Access

- URL: `yourdomain.com/admin/`
- Default login: `admin` / `password`
- Change password immediately after first login

### Step 4: WhatsApp Integration

Update the WhatsApp number in:
- `public/api/problems.php` (for notifications)
- Admin settings panel

## File Structure

```
├── src/                    # React frontend source
│   ├── components/         # Reusable components
│   ├── pages/             # Page components
│   ├── i18n/              # Internationalization
│   └── utils/             # Utility functions
├── public/
│   ├── api/               # PHP API endpoints
│   │   ├── config/        # Database configuration
│   │   └── admin/         # Admin API endpoints
│   ├── admin/             # PHP admin panel
│   │   ├── includes/      # Header, sidebar, footer
│   │   └── *.php          # Admin pages
│   └── uploads/           # File upload directory
└── README.md
```

## Key Features Implementation

### Multilingual Support
- All content stored in 3 languages in database
- Language detection and switching
- Proper font support for Devanagari script

### Problem Management System
- Citizen submission form
- WhatsApp notifications
- Status tracking (Pending → In Progress → Resolved)
- Admin management interface

### Media Management
- Image and video uploads
- YouTube embed support
- Gallery organization
- Press coverage management

### Volunteer System
- Registration form
- Admin approval workflow
- Task assignment
- Performance tracking

### Security Features
- Admin authentication
- File upload validation
- SQL injection prevention
- XSS protection
- CSRF protection

## API Endpoints

### Public APIs
- `GET /api/slides.php` - Hero slides
- `GET /api/profile.php` - Councillor profile
- `GET /api/news.php` - News and events
- `GET /api/testimonials.php` - Testimonials
- `GET /api/stats.php` - Public statistics
- `POST /api/problems.php` - Submit problems
- `POST /api/contact.php` - Contact messages

### Admin APIs
- `GET/PUT /api/admin/problems.php` - Problem management
- `GET /api/admin/dashboard-stats.php` - Dashboard statistics
- All CRUD operations for content management

## Deployment Notes

### cPanel Compatibility
- Uses standard PHP (no composer required)
- MySQL database (standard shared hosting)
- .htaccess for URL rewriting
- File permissions properly set

### Performance Optimization
- Image compression
- CSS/JS minification
- Database indexing
- Caching headers

### Security Considerations
- Input validation and sanitization
- File upload restrictions
- Directory access protection
- SQL injection prevention

## Support

For technical support or customization requests, contact the development team.

### Default Admin Credentials
- Username: `admin`
- Password: `password`

**Important**: Change the default password immediately after installation!