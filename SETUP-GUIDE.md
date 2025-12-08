# Email Integration Setup Guide for Dheeraj Developers Website

## 📋 What You Have Now

I've created 3 files for you:
1. **send-email.php** - Handles form submission and sends emails
2. **thank-you.html** - Success page after form submission
3. **index.html** - Updated with PHP form integration

## 🚀 Step-by-Step Setup Instructions

### **STEP 1: Check Your Hosting**

Your website needs to be hosted on a server that supports PHP. Check if you have:
- **Shared Hosting** (like Hostinger, Bluehost, GoDaddy) ✅ Has PHP
- **cPanel Hosting** ✅ Has PHP
- **Just opening HTML files locally** ❌ Won't work (needs server)

### **STEP 2: Upload Files to Your Server**

#### Option A: Using cPanel File Manager
1. Login to your cPanel
2. Go to **File Manager**
3. Navigate to **public_html** folder
4. Upload these files:
   - `index.html`
   - `send-email.php`
   - `thank-you.html`

#### Option B: Using FTP (FileZilla)
1. Download FileZilla (free FTP client)
2. Connect to your server using FTP credentials
3. Upload all 3 files to the root directory (usually `public_html` or `www`)

### **STEP 3: Configure Email Settings (IMPORTANT)**

#### If Basic PHP mail() Doesn't Work:

You need to check with your hosting provider if they support PHP `mail()` function.

**Most hosting providers require SMTP configuration.** Here's what to do:

1. **Get SMTP Details from Your Webmail:**
   - Login to your webmail
   - Look for SMTP settings (usually in Settings/Configuration)
   - Note down:
     - SMTP Host (e.g., mail.dheerajdevelopers.com)
     - SMTP Port (usually 587 or 465)
     - Username (info@dheerajdevelopers.com)
     - Password (your email password)

2. **I'll create an advanced version with SMTP** (see below)

### **STEP 4: Test Your Form**

1. Open your website: `https://yourwebsite.com`
2. Go to Contact section
3. Fill out the form
4. Click "Send Message"
5. You should be redirected to thank-you.html
6. Check `info@dheerajdevelopers.com` inbox

---

## 🔧 Advanced Setup (If Basic PHP mail() Doesn't Work)

Most hosting providers block the basic `mail()` function for security. You'll need to use **PHPMailer with SMTP**.

### Files Needed:
I'll create an SMTP version that uses your webmail credentials directly.

---

## ⚠️ Common Issues & Solutions

### Issue 1: "Page Not Found" Error
**Solution:** Make sure files are in the correct directory (usually `public_html`)

### Issue 2: Email Not Received
**Solutions:**
- Check spam/junk folder
- Verify `info@dheerajdevelopers.com` exists and is active
- Contact your hosting provider to enable PHP mail()
- Use SMTP version (I can provide this)

### Issue 3: Form Submits But No Redirect
**Solution:** Check if PHP is enabled on your server

---

## 📞 Next Steps

**Choose one option:**

### Option 1: Try Current Setup (Easiest)
1. Upload the 3 files
2. Test the form
3. If emails arrive ✅ Done!
4. If not, proceed to Option 2

### Option 2: Use SMTP (More Reliable)
Tell me and I'll create:
- `send-email-smtp.php` (uses your webmail SMTP)
- You'll need to provide SMTP settings from your webmail

### Option 3: Use FormSubmit (No Server Required)
- The previous solution I provided
- Works immediately, no server configuration needed
- Just need to activate once

---

## 📝 File Structure

Your website folder should look like this:
```
Dheeraj_developers/
├── index.html
├── send-email.php
├── thank-you.html
└── (other files)
```

---

## 🆘 Need Help?

If you encounter any issues:
1. Check your hosting control panel for PHP version (needs PHP 7.0+)
2. Contact your hosting provider and ask: "Is PHP mail() function enabled?"
3. Let me know which hosting provider you're using, and I can provide specific instructions

---

## ✅ Quick Test Checklist

- [ ] Files uploaded to server
- [ ] Website accessible via browser
- [ ] Form submits without errors
- [ ] Redirects to thank-you.html
- [ ] Email received at info@dheerajdevelopers.com
- [ ] Email contains all form fields

---

**Ready to proceed? Let me know if you need the SMTP version or have any questions!**
