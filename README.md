# 👥 Team Custom Post Type for WordPress

A **Custom Post Type** plugin for managing and displaying your team members in WordPress. Includes popup profiles, animations, and social links with a customizable shortcode.  

---

## 📌 Description

This code registers a **`cll_team`** custom post type with categories, integrates **ACF** fields for team member details, and outputs a responsive team grid via shortcode.  
Includes **Magnific Popup** for modal popups, **WOW.js** animations, and theme compatibility (e.g., OceanWP).

---

## ⚙️ Features

- Registers `cll_team` Custom Post Type
- Registers **Team Category** taxonomy
- Supports ACF fields:
  - Designation
  - Phone number
  - Email
  - LinkedIn link
  - Twitter link
- Animated popup modal for more details
- Social icon links
- Responsive grid layout
- Shortcode `[cll_team_member]` to display team members
- OceanWP child theme compatible

---

## 🔧 Requirements

- WordPress 5.8 or higher
- [Advanced Custom Fields (ACF)](https://wordpress.org/plugins/advanced-custom-fields/)
- OceanWP or compatible theme
- Font Awesome for social icons

---

## 🚀 Installation & Usage

1. **Add ACF Field Group** for `cll_team` post type:
   - `cll_team_designation` (Text)
   - `cll_team_phone_number` (Text)
   - `cll_team_email` (Email)
   - `cll_team_linkedin` (URL)
   - `cll_team_twitter` (URL)

2. **Add Team Members**  
   - Featured image = profile photo  
   - Fill in ACF fields for contact and social links  

3. **Insert Shortcode on Page**:
   ```php
   [cll_team_member]
