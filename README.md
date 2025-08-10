# ClearEast Trip - WordPress Website

A modern, responsive WordPress website for ClearEast Trip featuring clean design, storytelling elements, and WhatsApp-first interaction.

## 🚀 Quick Start

### Local Development
1. **Install XAMPP**: Download and install [XAMPP](https://www.apachefriends.org/)
2. **Clone Repository**: `git clone <your-repo-url>`
3. **Run Setup**: Execute `deploy-windows.bat` (Windows) or follow manual setup
4. **Access Website**: http://localhost/cleareasttrip

### Production Deployment
1. **Upload Theme**: Copy `wordpress-theme/` to your hosting provider
2. **Configure Database**: Update `wp-config.php` with production credentials
3. **Install Plugins**: Yoast SEO, Wordfence, UpdraftPlus
4. **Activate Theme**: ClearEast Trip theme in WordPress admin

## 📁 Project Structure

```
cleareast-trip-website/
├── wordpress-theme/           # Custom WordPress theme
│   ├── style.css             # Main stylesheet
│   ├── functions.php         # Theme functions
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   ├── index.php             # Homepage template
│   └── assets/
│       └── js/
│           └── main.js       # JavaScript functionality
├── documentation/            # Setup guides and documentation
├── deployment/              # Deployment scripts
├── .gitignore              # Git ignore rules
└── README.md               # This file
```

## 🎨 Features

- **Modern Design**: Clean, minimalist layout inspired by Granyon and Obys
- **Responsive**: Mobile-first design across all devices
- **WhatsApp Integration**: Sticky chat with guided inquiry flow
- **SEO Optimized**: Meta tags, schema markup, performance optimized
- **Interactive Elements**: Scroll animations, hover effects, parallax
- **Custom Post Types**: Destinations and Testimonials
- **Performance**: Optimized for 80+ PageSpeed score

## 🛠️ Technology Stack

- **CMS**: WordPress 6.x
- **Theme**: Custom PHP theme
- **Frontend**: HTML5, CSS3, JavaScript (jQuery)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Performance**: Optimized images, lazy loading, caching

## 📱 Key Sections

1. **Hero Section**: Cinematic landing with animated tagline
2. **What We Offer**: Service highlights with icons
3. **Destinations**: Regional storytelling (Bhutan, Darjeeling, Sikkim, etc.)
4. **Trip Tiers**: 3-tier journey structure
5. **Testimonials**: Customer reviews and feedback
6. **Contact**: WhatsApp-first communication

## 🔧 Customization

### Theme Files
- **Main CSS**: `wordpress-theme/style.css`
- **JavaScript**: `wordpress-theme/assets/js/main.js`
- **PHP Functions**: `wordpress-theme/functions.php`

### Brand Colors
```css
--primary-color: #2C5530;    /* Dark Green */
--secondary-color: #8BA892;  /* Light Green */
--accent-color: #E8F5E8;     /* Very Light Green */
--text-dark: #1A1A1A;        /* Dark Text */
--text-light: #6B7280;       /* Light Text */
```

## 🚀 Deployment

### Git Workflow
```bash
# Initialize repository
git init

# Add files
git add .

# Commit changes
git commit -m "Initial commit: ClearEast Trip WordPress theme"

# Add remote repository
git remote add origin <your-repo-url>

# Push to GitHub/GitLab
git push -u origin main
```

### Production Checklist
- [ ] Upload theme files to hosting
- [ ] Configure database connection
- [ ] Install required plugins
- [ ] Activate ClearEast Trip theme
- [ ] Configure SEO settings
- [ ] Test WhatsApp integration
- [ ] Optimize images and performance
- [ ] Set up SSL certificate
- [ ] Configure backups

## 📞 Support

- **Documentation**: Check `documentation/` folder
- **Setup Guide**: `WINDOWS_SETUP_GUIDE.md`
- **WordPress**: https://wordpress.org/support/
- **XAMPP**: https://www.apachefriends.org/docs.html

## 📄 License

This project is developed for ClearEast Trip. All rights reserved.

---

**ClearEast Trip** - Discover the Magic of Eastern India 🏔️
