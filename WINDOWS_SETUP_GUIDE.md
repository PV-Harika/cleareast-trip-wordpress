# ClearEast Trip - Windows Setup Guide

## 🚀 Quick Start (5 minutes)

### 1. Start XAMPP
- Open XAMPP Control Panel (should have opened automatically)
- Click "Start" for Apache and MySQL services
- Wait for both services to show green status

### 2. Access Your Website
- Open your browser
- Go to: **http://localhost/cleareasttrip**
- You should see the ClearEast Trip website

### 3. WordPress Admin (if needed)
- Go to: **http://localhost/cleareasttrip/wp-admin**
- Username: `admin`
- Password: `admin123` (or create new during setup)

## 📁 Project Structure

```
C:\xampp\htdocs\cleareasttrip\
├── wp-content\themes\cleareast-trip\  # Your custom theme
│   ├── style.css                      # Main stylesheet
│   ├── functions.php                  # Theme functions
│   ├── header.php                     # Header template
│   ├── footer.php                     # Footer template
│   ├── index.php                      # Homepage template
│   └── assets\js\main.js              # JavaScript functionality
├── wp-admin\                          # WordPress admin
└── wp-content\                        # WordPress content
```

## 🎨 Customization

### Theme Files Location
- **Main CSS**: `C:\xampp\htdocs\cleareasttrip\wp-content\themes\cleareast-trip\style.css`
- **JavaScript**: `C:\xampp\htdocs\cleareasttrip\wp-content\themes\cleareast-trip\assets\js\main.js`
- **PHP Functions**: `C:\xampp\htdocs\cleareasttrip\wp-content\themes\cleareast-trip\functions.php`

### Quick Edits
1. Open files in your preferred code editor (VS Code, Notepad++, etc.)
2. Make changes
3. Refresh browser to see updates

## 🔧 Troubleshooting

### XAMPP Services Won't Start
- Check if ports 80 and 3306 are free
- Run XAMPP as Administrator
- Check Windows Firewall settings

### Website Not Loading
- Ensure Apache is running (green in XAMPP)
- Check URL: `http://localhost/cleareasttrip`
- Clear browser cache

### Database Issues
- Ensure MySQL is running (green in XAMPP)
- Check database connection in `wp-config.php`

## 📱 Features Included

✅ **Modern Design**: Clean, minimalist layout  
✅ **Responsive**: Works on all devices  
✅ **WhatsApp Integration**: Sticky chat button  
✅ **SEO Optimized**: Meta tags, schema markup  
✅ **Performance**: Optimized for speed  
✅ **Interactive**: Scroll animations, hover effects  

## 🚀 Next Steps

1. **Customize Content**: Edit text, images, and colors
2. **Add Plugins**: Install Yoast SEO, Wordfence, etc.
3. **Create Content**: Add destinations, testimonials, blog posts
4. **Test Performance**: Use Google PageSpeed Insights
5. **Deploy Live**: Upload to your hosting provider

## 📞 Support

- **XAMPP Documentation**: https://www.apachefriends.org/docs.html
- **WordPress Documentation**: https://wordpress.org/support/
- **Project Files**: Check the `wordpress-theme/` folder for all custom code

---

**Your ClearEast Trip website is now running locally!** 🎉
