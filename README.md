# PaperBoat Academy WordPress Theme

A minimal, clean educational platform WordPress theme inspired by PaperBoat Academy.

## Features

- **Minimal Design**: Clean, modern educational platform with spacious layout
- **Responsive**: Mobile-first design that works on all devices
- **Custom Post Types**: Built-in Courses and Lessons post types
- **Video Support**: Embed YouTube videos or self-hosted videos
- **Course Management**: Organize courses by categories and levels
- **Parent-Focused**: Features designed for parental involvement
- **Smooth Animations**: Subtle fade-in effects and hover transitions

## Theme Structure

### Essential Files
- `style.css` - Main stylesheet with responsive design
- `index.php` - Default template
- `functions.php` - Theme functionality and custom post types
- `header.php` - Header with sticky navigation
- `footer.php` - Footer with links and copyright
- `front-page.php` - Homepage with all sections
- `page.php` - Default page template

### Course Templates
- `single-course.php` - Individual course page with lessons
- `archive-course.php` - Course listing page

### Assets
- `js/script.js` - JavaScript for interactions and animations

## Custom Post Types

### Courses
- Title, description, and featured image
- Course categories (Mathematics, Science, etc.)
- Course levels (Elementary, Middle School, High School)
- Number of lessons
- Video URL for introduction

### Lessons
- Title and content
- Video URL for lesson content
- Associated course relationship

## Design System

### Colors
- Primary: #3b82f6 (soft blue)
- Background: #ffffff (white)
- Light backgrounds: #f8f9fa, #f1f3f5
- Text: #333 (dark), #666 (medium)

### Typography
- Font: System font stack (Inter-like)
- Large, readable typography
- Clear hierarchy with proper spacing

### Spacing
- Sections: 80px-120px padding
- Cards: 2rem padding
- Generous vertical spacing throughout

### Components
- Buttons: Rounded-full, primary and outline styles
- Cards: Subtle shadows with hover effects
- Navigation: Sticky header with mobile menu

## Homepage Sections

1. **Hero Section** - Large heading, description, dual CTAs
2. **Course Categories** - 6-category grid with hover effects
3. **Features Section** - 3-column feature showcase
4. **Parent-Focused Section** - Two-column layout
5. **Pricing Section** - Centered pricing card
6. **Teaching Approach** - Feature cards explaining methodology
7. **Course Breakdown** - Courses grouped by level
8. **Video Preview** - Sample lesson thumbnails
9. **Testimonials** - Student and parent testimonials
10. **Final CTA** - Strong call-to-action section

## Installation

1. Upload the `papaerboat` folder to `/wp-content/themes/`
2. Activate the theme in WordPress admin
3. Configure menus in Appearance > Menus
4. Create courses and lessons in the WordPress admin

## Customization

### Colors
Edit the color variables in `style.css` to customize the theme colors.

### Fonts
Replace the font stack in `style.css` to use custom fonts.

### Layout
Adjust grid layouts and spacing in the CSS grid classes.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

GNU General Public License v2 or later

## Changelog

### 1.0.0
- Initial release
- Complete homepage layout
- Custom post types for courses and lessons
- Responsive design
- Mobile menu functionality
- Smooth animations and interactions
