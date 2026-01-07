# Tarikul Theme

A modern, responsive one-page WordPress theme for personal portfolios.

## Features

- ✨ Modern one-page design
- 📱 Fully responsive
- 🎨 Smooth animations and transitions
- 🔌 Integration with TRK Skills API plugin
- ⚡ Fast and lightweight
- 🎯 SEO-friendly
- 🌈 Customizable color scheme
- 🎭 Independent theme (no parent theme required)

## Installation

1. Upload the `tarikul-theme` folder to `/wp-content/themes/`
2. Activate the theme from WordPress admin panel
3. Go to **Appearance → Themes** and activate "Tarikul Theme"

## Setup

### 1. Create Homepage

1. Go to **Pages → Add New**
2. Create a page titled "Home"
3. Select **Template: One Page Layout** from the page attributes
4. Go to **Settings → Reading**
5. Set "A static page" and select "Home" as the homepage

### 2. Add Content

**Hero Section:**
- Automatically displays with your name and tagline
- Edit text in `front-page.php` to customize

**About Section:**
- Add content to your homepage
- Upload a featured image for your profile picture

**Skills Section:**
- Activate the "TRK Skills API" plugin
- Add skills via **Skills → Add New** in WordPress admin

**Portfolio Section:**
- Create posts in the "Portfolio" category
- Or customize to use a custom post type

**Contact Section:**
- Edit contact links in `front-page.php`
- Update email, GitHub, and LinkedIn URLs

### 3. Customize Styles

Edit `/wp-content/themes/tarikul-theme/style.css` to change:
- Colors (see `:root` CSS variables)
- Fonts
- Layout
- Animations

## File Structure

```
tarikul-theme/
├── style.css              # Main stylesheet with all custom styles
├── functions.php          # Theme functions and setup
├── header.php             # Header template
├── footer.php             # Footer template
├── index.php              # Main template file
├── front-page.php         # One-page homepage template
├── single.php             # Single post template
├── page.php               # Page template
├── search.php             # Search results template
├── screenshot.png         # Theme screenshot
├── README.md              # Documentation
├── js/
│   └── custom.js          # Custom JavaScript
├── inc/
│   └── template-tags.php  # Custom template functions
└── template-parts/
    ├── content.php        # Post content template
    ├── content-page.php   # Page content template
    ├── content-search.php # Search result template
    └── content-none.php   # No results template
```

## Customization

### Color Scheme

Edit CSS variables in `style.css`:

```css
:root {
    --primary-color: #2563eb;    /* Main blue */
    --secondary-color: #1e40af;  /* Darker blue */
    --accent-color: #f59e0b;     /* Orange accent */
}
```

### Sections

The one-page layout includes:
- **#home** - Hero section
- **#about** - About me section
- **#skills** - Skills display (from TRK Skills API)
- **#portfolio** - Portfolio grid
- **#contact** - Contact information

## Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher
- Recommended Plugin: TRK Skills API

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Credits

- Based on Twenty Twenty-Four theme
- Icons: Unicode emojis
- Animations: CSS3

## License

GPL v2 or later

## Support

For issues or questions, visit: https://example.com/support

## Changelog

### Version 1.0.0
- Initial release
- One-page layout
- Skills integration
- Responsive design
- Smooth animations
