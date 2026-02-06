# Setup Virtual Host for Direct Access

## Option 1: Quick Fix - Just add /career_guide to URL
Simply use: `https://your-ngrok-url.ngrok-free.app/career_guide`

## Option 2: Configure Virtual Host (for cleaner URL)

### Step 1: Edit XAMPP Virtual Hosts
1. Open: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
2. Add this at the bottom:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/xampp/htdocs/career_guide"
    ServerName career-guide.local
    <Directory "C:/xampp/htdocs/career_guide">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Step 2: Enable Virtual Hosts
1. Open: `C:\xampp\apache\conf\httpd.conf`
2. Find and uncomment this line (remove the #):
```apache
Include conf/extra/httpd-vhosts.conf
```

### Step 3: Edit Windows Hosts File
1. Open Notepad as Administrator
2. Open: `C:\Windows\System32\drivers\etc\hosts`
3. Add this line:
```
127.0.0.1 career-guide.local
```

### Step 4: Restart Apache
- Restart Apache in XAMPP Control Panel

### Step 5: Update Ngrok
Instead of `ngrok http 80`, use:
```bash
ngrok http career-guide.local:80
```

Now your ngrok URL will go directly to Career Guide!

## Option 3: Rename XAMPP Index (Simpler)
1. Rename `C:\xampp\htdocs\index.php` to `index.php.backup`
2. This stops the dashboard redirect
3. Then you'll see directory listing at root, can click into career_guide

**Recommended: Use Option 1 for quickest solution, or Option 3 for simplicity.**
