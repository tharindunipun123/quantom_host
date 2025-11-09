# Tawk.io Live Chat Setup Guide

## 🎯 Overview
Tawk.io has been integrated into your QuantumHost.cloud platform. Follow these steps to activate it with your own account.

## 📋 Setup Instructions

### Step 1: Create Tawk.io Account
1. Go to [https://www.tawk.to/](https://www.tawk.to/)
2. Click **"Sign Up Free"**
3. Create your account (it's completely free!)
4. Verify your email address

### Step 2: Create a Property
1. After logging in, click **"Add Property"**
2. Enter your website details:
   - **Property Name:** QuantumHost.cloud
   - **Website URL:** http://localhost/webhost (or your actual domain)
3. Click **"Add Property"**

### Step 3: Get Your Widget Code
1. In your Tawk.io dashboard, go to **"Administration"** → **"Channels"**
2. Click on **"Chat Widget"**
3. You'll see a code snippet that looks like this:
   ```javascript
   <!--Start of Tawk.to Script-->
   <script type="text/javascript">
   var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
   (function(){
   var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
   s1.async=true;
   s1.src='https://embed.tawk.to/YOUR_PROPERTY_ID/YOUR_WIDGET_ID';
   s1.charset='UTF-8';
   s1.setAttribute('crossorigin','*');
   s0.parentNode.insertBefore(s1,s0);
   })();
   </script>
   <!--End of Tawk.to Script-->
   ```

### Step 4: Update Your Website
1. Open `includes/header.php` in your code editor
2. Find this line (around line 213):
   ```javascript
   s1.src='https://embed.tawk.to/YOUR_PROPERTY_ID/YOUR_WIDGET_ID';
   ```
3. Replace `YOUR_PROPERTY_ID/YOUR_WIDGET_ID` with your actual IDs from Tawk.io
4. Save the file

**Example:**
```javascript
s1.src='https://embed.tawk.to/5f8a9b1c4c3b2e1a2f3d4e5f/1ek2l3m4n5o6p7q8';
```

### Step 5: Test the Chat Widget
1. Open your website in a browser
2. You should see a chat widget in the bottom-right corner
3. Click on it to test the chat functionality
4. You'll receive messages in your Tawk.io dashboard

## 🎨 Customization Options

### Widget Appearance
In your Tawk.io dashboard, you can customize:
- **Widget Color** - Match your brand colors (#FF7A00 orange or #0057FF blue)
- **Widget Position** - Bottom right, bottom left, etc.
- **Widget Size** - Small, medium, or large
- **Welcome Message** - Customize greeting text
- **Offline Message** - What visitors see when you're away

### Recommended Settings for QuantumHost.cloud:
1. **Primary Color:** `#FF7A00` (Orange)
2. **Widget Position:** Bottom Right
3. **Welcome Message:** "Welcome to QuantumHost.cloud! How can we help you today?"
4. **Offline Message:** "We're currently offline. Leave us a message and we'll get back to you!"

## 📱 Features Available

### For Visitors:
- ✅ Real-time chat with support team
- ✅ File sharing capability
- ✅ Chat history
- ✅ Mobile-friendly interface
- ✅ Pre-chat form (optional)

### For Admins:
- ✅ Desktop and mobile apps
- ✅ Multiple agents support
- ✅ Chat history and transcripts
- ✅ Visitor monitoring
- ✅ Canned responses
- ✅ Triggers and automation
- ✅ Analytics and reports

## 🔧 Advanced Configuration

### Hide Chat on Specific Pages
If you want to hide the chat widget on certain pages, add this code:

```javascript
<script type="text/javascript">
Tawk_API.onLoad = function(){
    // Hide widget on login/register pages
    if(window.location.pathname.includes('login.php') || 
       window.location.pathname.includes('register.php')) {
        Tawk_API.hideWidget();
    }
};
</script>
```

### Set User Information
To pre-fill visitor information for logged-in users, add this in `header.php`:

```javascript
<?php if (is_logged_in()): ?>
<script type="text/javascript">
Tawk_API.onLoad = function(){
    Tawk_API.setAttributes({
        'name': '<?php echo $_SESSION['user_name']; ?>',
        'email': '<?php echo $_SESSION['user_email']; ?>',
        'hash': 'hash-value' // For secure mode
    }, function(error){});
};
</script>
<?php endif; ?>
```

### Customize Widget Visibility
```javascript
<script type="text/javascript">
// Show widget only on specific pages
Tawk_API.onLoad = function(){
    var showOnPages = ['/', '/vps-plans.php', '/contact.php'];
    var currentPage = window.location.pathname;
    
    if(!showOnPages.some(page => currentPage.includes(page))) {
        Tawk_API.hideWidget();
    }
};
</script>
```

## 📊 Monitoring and Analytics

### View Chat Statistics:
1. Go to Tawk.io Dashboard
2. Click **"Monitoring"** → **"Dashboard"**
3. View metrics:
   - Total chats
   - Response time
   - Customer satisfaction
   - Agent performance

### Set Up Triggers:
1. Go to **"Administration"** → **"Triggers"**
2. Create automated messages based on:
   - Time on page
   - Pages visited
   - Exit intent
   - Returning visitors

## 🔔 Notifications

### Desktop Notifications:
- Enable browser notifications in Tawk.io settings
- Get notified when visitors start a chat

### Email Notifications:
- Configure email alerts for missed chats
- Receive transcripts of conversations

### Mobile App:
- Download Tawk.io app for iOS/Android
- Respond to chats on the go

## 🛡️ Security Features

### Secure Mode:
Enable secure mode to verify user identity:
1. Go to **"Administration"** → **"Security"**
2. Enable **"Secure Mode"**
3. Generate API key
4. Implement hash verification in your code

## 💡 Best Practices

1. **Response Time:** Aim to respond within 1-2 minutes
2. **Availability:** Set accurate online/offline hours
3. **Canned Responses:** Create templates for common questions
4. **Agent Training:** Train your team on professional chat etiquette
5. **Follow-up:** Send chat transcripts via email
6. **Analytics:** Review chat data weekly to improve service

## 🆘 Troubleshooting

### Widget Not Showing?
- Check if the Property ID and Widget ID are correct
- Clear browser cache
- Check browser console for errors
- Verify JavaScript is enabled

### Widget Showing But Not Working?
- Check internet connection
- Verify Tawk.io service status
- Test in incognito/private browsing mode

### Can't Receive Messages?
- Check if you're logged into Tawk.io dashboard
- Verify notification settings
- Check spam folder for email notifications

## 📞 Support

### Tawk.io Support:
- **Help Center:** https://help.tawk.to/
- **Email:** support@tawk.to
- **Live Chat:** Available on tawk.to website

### QuantumHost.cloud Integration:
- Check `includes/header.php` for the integration code
- Ensure the script is loading before `</head>` tag
- Test on multiple browsers

## ✅ Checklist

- [ ] Created Tawk.io account
- [ ] Added property for QuantumHost.cloud
- [ ] Copied Property ID and Widget ID
- [ ] Updated `includes/header.php` with correct IDs
- [ ] Tested chat widget on website
- [ ] Customized widget appearance
- [ ] Set up welcome message
- [ ] Configured offline message
- [ ] Installed mobile app (optional)
- [ ] Trained team members (if applicable)

---

**Note:** Tawk.io is 100% free with unlimited agents and chats. No credit card required!

**Current Status:** ✅ Integrated (Requires configuration with your Tawk.io account)
