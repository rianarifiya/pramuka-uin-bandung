# Gerakan Pramuka UIN Sunan Gunung Djati Bandung - Website Frontend

Front-end website implementation based on Figma design for Gerakan Pramuka UIN Sunan Gunung Djati Bandung.

## Project Structure

```
pramuka-uin-bandung/
├── assets/
│   ├── css/
│   │   ├── main.css          # Main stylesheet with CSS variables and base styles
│   │   ├── login.css         # Login page styles
│   │   ├── home.css          # Home page styles
│   │   ├── history.css       # History page styles
│   │   ├── documentation.css # Documentation page styles
│   │   ├── detail.css        # Detail view page styles
│   │   ├── profile.css       # Profile page styles
│   │   ├── admin.css         # Admin dashboard styles
│   │   └── contact.css       # Contact page styles
│   └── images/               # Images and assets
│       ├── social/           # Social media icons
│       └── units/            # Unit logos and images
├── auth/
│   ├── login_process.php     # Login handler (placeholder for future DB integration)
│   └── logout.php            # Logout handler
├── components/
│   ├── header.php            # Reusable header/navbar component
│   └── footer.php            # Reusable footer component
├── index.php                 # Home page
├── login.php                 # Login page
├── history.php               # History/Sejarah page
├── documentation.php         # Documentation page
├── detail.php                # Unit detail view page
├── profile.php               # User profile page
├── admin.php                 # Admin dashboard page
├── contact.php               # Contact page
└── README.md                 # This file
```

## Pages Implemented

1. **Login** (`login.php`) - User authentication page
2. **Home** (`index.php`) - Main landing page with unit cards
3. **History** (`history.php`) - History and information about the organization
4. **Documentation** (`documentation.php`) - Gallery of activities and events
5. **Detail View** (`detail.php`) - Detailed view of individual units
6. **Profile** (`profile.php`) - User profile and activity history
7. **Admin Dashboard** (`admin.php`) - Admin control panel
8. **Contact** (`contact.php`) - Contact information page

## Design Specifications

### Colors
- Primary Blue: `#0A4174`
- Dark Blue: `#082846`
- White: `#FFFFFF`
- Light Gray: `#ECEEF2`
- Text Dark: `#001D39`

### Typography
- **Montserrat** - Headings and emphasis (weights: 400, 500, 700, 800, 900)
- **DM Sans** - Body text and navigation (weights: 400, 500, 700)
- **Poppins** - Section titles (weights: 400, 700)
- **Inter** - Profile and admin sections (weights: 400, 600, 700)

### Layout
- Container Width: 1280px
- Navigation Height: 118px
- Responsive breakpoints at 1024px and 768px

## Running the Project

### Using Laragon (Windows)

1. Ensure Laragon is running
2. The project should be accessible at: `http://pramuka-uin-bandung.test` or `http://localhost/pramuka-uin-bandung`
3. Navigate to the login page to start

### Using PHP Built-in Server

```bash
cd pramuka-uin-bandung
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.

## Authentication

Currently, the authentication system is a placeholder:
- Any email and password combination will log you in
- Use `admin@pramuka.uin.ac.id` as email to get admin access
- In the future, this will be connected to a database

## Required Images

The following images need to be added to `assets/images/`:

### Logos
- `logo-rumah.png` - Main logo (95x95px)

### Login Page
- `login-image-1.png` - Login background image 1 (605x757px)
- `login-image-2.png` - Login background image 2 (428x535px)

### Home Page
- `hero-image.png` - Hero section image (540x640px)
- `video-thumbnail.png` - Video thumbnail (51x52px)
- `unit-protokol.png` - Unit Protokol avatar (150x150px)
- `unit-perskom.png` - Unit Perskom avatar (136x134px)
- `unit-liska.png` - Unit Liska avatar (150x150px)
- `coming-soon-1.png` - Coming soon image 1 (457x490px)
- `coming-soon-2.png` - Coming soon image 2 (457x490px)

### History Page
- `sgd-logo.png` - Sunan Gunung Djati logo (161x186px)
- `pkw-logo.png` - Pakungwati logo (159x183px)

### Documentation Page
- `documentation-header.png` - Documentation header image (499x350px)
- `activity-placeholder.jpg` - Activity card images (297x194px)

### Detail Page
- `unit-protokol-logo.png` - Unit Protokol detail logo (382x319px)
- `gallery-placeholder.jpg` - Gallery images (300x400px)

### Profile Page
- `profile-avatar.png` - Profile avatar placeholder (387x316px)

### Footer
- `social/facebook.png` - Facebook icon (39x39px)
- `social/youtube.png` - YouTube icon (45x39px)
- `social/instagram.png` - Instagram icon (43x39px)
- `social/google.png` - Google icon (34x35px)
- `contact-icon.png` - Contact icon (29x35px)
- `email-icon.png` - Email icon (24x24px)

## Future Enhancements

- Database integration for user authentication
- Database integration for content management
- Image upload functionality
- User registration system
- Activity registration system
- Admin content management

## Notes

- All pages are functional and navigable
- Styling matches the Figma design specifications
- Code is structured for easy database integration
- Reusable components (header, footer) are implemented
- Responsive design considerations are included

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

