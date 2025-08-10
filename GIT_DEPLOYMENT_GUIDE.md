# Git Deployment Guide - ClearEast Trip WordPress

## 🚀 Git Repository Setup

### 1. Create GitHub/GitLab Repository

#### GitHub:
1. Go to [GitHub.com](https://github.com)
2. Click "New repository"
3. Name: `cleareast-trip-wordpress`
4. Description: "Modern WordPress website for ClearEast Trip with WhatsApp integration"
5. Make it **Public** or **Private** (your choice)
6. Don't initialize with README (we already have one)
7. Click "Create repository"

#### GitLab:
1. Go to [GitLab.com](https://gitlab.com)
2. Click "New project"
3. Choose "Create blank project"
4. Name: `cleareast-trip-wordpress`
5. Description: "Modern WordPress website for ClearEast Trip with WhatsApp integration"
6. Make it **Public** or **Private** (your choice)
7. Click "Create project"

### 2. Connect Local Repository to Remote

```bash
# Add remote repository (replace with your actual URL)
git remote add origin https://github.com/yourusername/cleareast-trip-wordpress.git
# OR for GitLab
git remote add origin https://gitlab.com/yourusername/cleareast-trip-wordpress.git

# Push to remote repository
git push -u origin master
```

### 3. Verify Repository

Visit your repository URL to confirm files are uploaded:
- **GitHub**: `https://github.com/yourusername/cleareast-trip-wordpress`
- **GitLab**: `https://gitlab.com/yourusername/cleareast-trip-wordpress`

## 📁 Repository Structure

Your Git repository contains:

```
cleareast-trip-wordpress/
├── wordpress-theme/           # Custom WordPress theme
│   ├── style.css             # Main stylesheet (2,000+ lines)
│   ├── functions.php         # Theme functions (500+ lines)
│   ├── header.php            # Header template
│   ├── footer.php            # Footer template
│   ├── index.php             # Homepage template
│   └── assets/
│       └── js/
│           └── main.js       # JavaScript functionality
├── documentation/            # Setup guides
├── .gitignore              # Git ignore rules
├── README.md               # Project documentation
├── WINDOWS_SETUP_GUIDE.md  # Windows setup instructions
└── PROJECT_SUMMARY.md      # Project overview
```

## 🔄 Git Workflow

### Daily Development Workflow

```bash
# 1. Check current status
git status

# 2. Pull latest changes (if working with team)
git pull origin master

# 3. Make your changes to theme files

# 4. Add changes
git add .

# 5. Commit with descriptive message
git commit -m "Add new destination page for Bhutan"

# 6. Push to remote
git push origin master
```

### Feature Development

```bash
# Create feature branch
git checkout -b feature/whatsapp-enhancements

# Make changes
# ... edit files ...

# Add and commit
git add .
git commit -m "Enhance WhatsApp integration with guided questions"

# Push feature branch
git push origin feature/whatsapp-enhancements

# Create Pull Request (GitHub) or Merge Request (GitLab)
# Then merge to master
```

## 🌐 Production Deployment

### Option 1: Manual Deployment

1. **Download from Git**:
   ```bash
   git clone https://github.com/yourusername/cleareast-trip-wordpress.git
   ```

2. **Upload Theme Files**:
   - Upload `wordpress-theme/` folder to your hosting provider
   - Place in `/wp-content/themes/cleareast-trip/`

3. **Configure WordPress**:
   - Install WordPress on your hosting
   - Activate ClearEast Trip theme
   - Install required plugins

### Option 2: Automated Deployment (GitHub Actions)

Create `.github/workflows/deploy.yml`:

```yaml
name: Deploy to Production

on:
  push:
    branches: [ master ]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v2
    
    - name: Deploy to hosting
      uses: appleboy/ssh-action@v0.1.4
      with:
        host: ${{ secrets.HOST }}
        username: ${{ secrets.USERNAME }}
        key: ${{ secrets.KEY }}
        script: |
          cd /var/www/yourdomain.com
          git pull origin master
          cp -r wordpress-theme/* wp-content/themes/cleareast-trip/
          chmod -R 755 wp-content/themes/cleareast-trip/
```

## 🔧 Branch Strategy

### Recommended Branch Structure

```
master (main branch)
├── develop (development branch)
├── feature/whatsapp-enhancements
├── feature/new-destinations
├── hotfix/security-update
└── release/v1.1.0
```

### Branch Naming Convention

- `feature/` - New features
- `bugfix/` - Bug fixes
- `hotfix/` - Urgent fixes
- `release/` - Release preparation

## 📝 Commit Message Guidelines

### Format
```
type(scope): description

[optional body]

[optional footer]
```

### Types
- `feat` - New feature
- `fix` - Bug fix
- `docs` - Documentation
- `style` - Formatting
- `refactor` - Code refactoring
- `test` - Adding tests
- `chore` - Maintenance

### Examples
```bash
git commit -m "feat(whatsapp): add guided inquiry questions"
git commit -m "fix(style): resolve mobile navigation issues"
git commit -m "docs(readme): update deployment instructions"
```

## 🔒 Security Best Practices

### 1. Never Commit Sensitive Data
- Database credentials
- API keys
- Passwords
- Personal information

### 2. Use Environment Variables
```php
// In wp-config.php
define('DB_NAME', $_ENV['DB_NAME']);
define('DB_USER', $_ENV['DB_USER']);
define('DB_PASSWORD', $_ENV['DB_PASSWORD']);
```

### 3. Regular Security Updates
```bash
# Keep WordPress core updated
# Keep plugins updated
# Monitor security advisories
```

## 📊 Repository Analytics

### Track Your Progress
- **Commits**: Track development activity
- **Issues**: Bug reports and feature requests
- **Pull Requests**: Code reviews and collaboration
- **Releases**: Version management

### GitHub Insights
- Traffic analytics
- Contributor statistics
- Code frequency
- Network graph

## 🚀 Next Steps

1. **Set up repository** on GitHub/GitLab
2. **Push your code** to remote repository
3. **Invite collaborators** (if working with team)
4. **Set up deployment** pipeline
5. **Configure branch protection** rules
6. **Set up issue templates** for bug reports
7. **Create release tags** for version management

## 📞 Support

- **Git Documentation**: https://git-scm.com/doc
- **GitHub Guides**: https://guides.github.com/
- **GitLab Documentation**: https://docs.gitlab.com/
- **WordPress Git**: https://wordpress.org/git/

---

**Your ClearEast Trip WordPress project is now Git-ready!** 🎉
