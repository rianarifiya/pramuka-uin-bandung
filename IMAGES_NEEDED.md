# Images Needed for the Website

This document lists all images that need to be added to the project. You can extract these from the Figma design or use placeholder images for development.

## Image Locations

All images should be placed in the `assets/images/` directory with the following structure:

```
assets/images/
├── logo-rumah.png
├── login-image-1.png
├── login-image-2.png
├── hero-image.png
├── video-thumbnail.png
├── unit-protokol.png
├── unit-perskom.png
├── unit-liska.png
├── coming-soon-1.png
├── coming-soon-2.png
├── sgd-logo.png
├── pkw-logo.png
├── documentation-header.png
├── activity-placeholder.jpg
├── unit-protokol-logo.png
├── gallery-placeholder.jpg
├── profile-avatar.png
└── social/
    ├── facebook.png
    ├── youtube.png
    ├── instagram.png
    └── google.png
```

## Image Specifications

### Logos and Icons

1. **logo-rumah.png**
   - Size: 95x95px
   - Used in: Header, Footer
   - Description: Main organization logo

2. **Social Media Icons**
   - facebook.png: 39x39px
   - youtube.png: 45x39px
   - instagram.png: 43x39px
   - google.png: 34x35px
   - Used in: Footer

### Login Page

3. **login-image-1.png**
   - Size: 605x757px
   - Used in: Login page left section (background)

4. **login-image-2.png**
   - Size: 428x535px
   - Used in: Login page left section (overlay)

### Home Page

5. **hero-image.png**
   - Size: 540x640px
   - Used in: Home page hero section

6. **video-thumbnail.png**
   - Size: 51x52px
   - Used in: Home page video section

7. **Unit Avatars**
   - unit-protokol.png: 150x150px (circular)
   - unit-perskom.png: 136x134px (circular)
   - unit-liska.png: 150x150px (circular)
   - Used in: Home page units grid

8. **Coming Soon Images**
   - coming-soon-1.png: 457x490px
   - coming-soon-2.png: 457x490px
   - Used in: Home page coming soon section

### History Page

9. **sgd-logo.png**
   - Size: 161x186px
   - Used in: History page (Sunan Gunung Djati logo)

10. **pkw-logo.png**
    - Size: 159x183px
    - Used in: History page (Pakungwati logo)

### Documentation Page

11. **documentation-header.png**
    - Size: 499x350px
    - Used in: Documentation page header

12. **activity-placeholder.jpg**
    - Size: 297x194px (multiple instances)
    - Used in: Documentation page activities grid

### Detail Page

13. **unit-protokol-logo.png** (and similar for other units)
    - Size: 382x319px
    - Used in: Unit detail page

14. **gallery-placeholder.jpg**
    - Size: 300x400px (multiple instances)
    - Used in: Unit detail page gallery

### Profile Page

15. **profile-avatar.png**
    - Size: 387x316px
    - Used in: Profile page

## How to Extract Images from Figma

1. Open the Figma design file
2. Select the image/component you need
3. In the right panel, click "Export" 
4. Choose PNG format
5. Set the appropriate size (2x or 3x for better quality)
6. Export and save with the exact filename listed above

## Placeholder Images

For development purposes, you can use placeholder services like:
- https://via.placeholder.com/WIDTHxHEIGHT
- https://placehold.co/WIDTHxHEIGHT

Example:
```html
<img src="https://placehold.co/95x95" alt="Logo">
```

Or create simple colored rectangles matching the design colors as placeholders.

