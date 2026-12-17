# RH Cleaning Solutions – Self-Contained Static Website (GitHub Pages)

Professional website for RH Cleaning Solutions LTD (North Wales).  
Every HTML page is **fully self-contained**: required CSS and JavaScript are embedded inline.  
No dependency on external local CSS or JS files at runtime.

## Structure

```
rh-cleaning-redevelopment/
├── *.html                  # 16 self-contained pages (CSS + JS embedded)
├── css/styles.css          # Original CSS retained as backup/reference only
├── js/main.js              # Original JS retained as backup/reference only
├── form-handler.php        # Inactive PHP backup (not used on GitHub Pages)
├── images/                 # Logos, favicon, service images
├── robots.txt
├── sitemap.xml
└── .htaccess               # Not used on GitHub Pages
```

## Form (Web3Forms)

- Endpoint: `https://api.web3forms.com/submit`
- Access key in `contact.html` (replace `YOUR_WEB3FORMS_ACCESS_KEY_HERE`)
- Destination email: configure in Web3Forms dashboard → **info@rhcleaningsolution.co.uk**
- Fields preserved: name, email, phone, service, message, source
- Honeypot: `website_url`
- Web3Forms botcheck: hidden checkbox `botcheck`
- Client validation: name ≥ 2 chars (trimmed), phone ≥ 10 digits, email format, message ≥ 10 chars
- Success → `https://rhcleaningsolution.co.uk/thank-you.html`
- Failure → existing `.form-error` styling, no redirect
- Submit button disabled while sending (prevents accidental double submit)
- Server-side rate limiting / spam protection is handled by Web3Forms (GitHub Pages cannot run PHP sessions)

## Deployment

1. Insert your real Web3Forms Access Key in `contact.html`.
2. Push the folder contents to a GitHub repository.
3. Enable GitHub Pages (branch → root or /docs).
4. Optional: custom domain `rhcleaningsolution.co.uk`.

All asset paths (images, etc.) remain relative and work on GitHub Pages.

## Notes

- Design, layout, colours, fonts, spacing and responsiveness are unchanged.
- Original `css/styles.css` and `js/main.js` are kept only as backups; HTML pages do not load them.
- `form-handler.php` is inactive and not required.
