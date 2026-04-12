# MONOCHROME - Print-on-Demand Store Template

A production-ready POD (print-on-demand) e-commerce template with Snipcart integration. Modern, minimalist design with monochrome aesthetic.

## Features

- ✅ **Snipcart v3.7 Integration** - Full shopping cart and checkout functionality
- ✅ **Responsive Design** - Mobile-first, works on all devices
- ✅ **Clean Monochrome Aesthetic** - Professional black/white/gray palette
- ✅ **Product Variants** - Size and color options with Snipcart custom fields
- ✅ **Printful Webhook Handler** - Ready for Printful order fulfillment
- ✅ **Production-Ready** - Just add your API keys and customize

## File Structure

```
pod-store-template/
├── index.html              # Landing page with featured products
├── checkout.html           # Checkout information page
├── webhook.php             # Printful fulfillment handler
├── README.md               # This file
├── css/
│   ├── style.css           # Main stylesheet
│   └── cart.css            # Snipcart customization styles
├── js/
│   └── cart.js             # Cart functionality and events
├── shop/
│   └── index.html          # Product catalog page
└── products/
    ├── essential-tee.html  # Product detail page
    ├── hoodie.html         # Product detail page
    └── cap.html            # Product detail page
```

## Quick Start

### 1. Get Your Snipcart API Key

1. Sign up at [snipcart.com](https://snipcart.com)
2. Go to **Account > API Keys**
3. Copy your **Public API Key** (test or live)

### 2. Configure the Template

Replace `YOUR_SNIPCART_API_KEY` in all HTML files:

```html
<div hidden id="snipcart" data-api-key="YOUR_SNIPCART_API_KEY"></div>
```

With your actual key:

```html
<div hidden id="snipcart" data-api-key="Y2Vzdf3434df3..."></div>
```

Files to update:
- `index.html`
- `shop/index.html`
- `products/essential-tee.html`
- `products/hoodie.html`
- `products/cap.html`
- `checkout.html`

### 3. Deploy to a Static Host

Upload all files to:
- **Netlify** - Free, easy deployment
- **Vercel** - Free, great for static sites
- **GitHub Pages** - Free with GitHub repo
- **Cloudflare Pages** - Free, fast CDN
- **Any web server** - Apache, Nginx, etc.

### 4. Configure Snipcart Webhooks (Optional)

For Printful fulfillment integration:

1. In your Snipcart dashboard, go to **Settings > Webhooks**
2. Add your webhook URL: `https://yourdomain.com/webhook.php`
3. Select the events you want (order.completed, etc.)

### 5. Configure Printful (Optional)

1. Sign up at [printful.com](https://printful.com)
2. Get your API key from **Account > API**
3. Set the environment variable:

```bash
export PRINTFUL_API_KEY="your_printful_api_key"
```

Or edit `webhook.php` and replace the placeholder:

```php
define('PRINTFUL_API_KEY', 'your_printful_api_key');
```

## Product Configuration

### Adding Size/Color Variants

Products use Snipcart custom fields for variants. In your product HTML:

```html
<button class="btn snipcart-add-item"
    data-item-id="your-product-id"
    data-item-price="28.00"
    data-item-url="/products/your-product.html"
    data-item-name="Your Product Name"
    data-item-image="/images/product.jpg"
    data-item-custom1-name="Size"
    data-item-custom1-options="S|M|L|XL|2XL"
    data-item-custom2-name="Color"
    data-item-custom2-options="Black|White|Navy">
    Add to Cart
</button>
```

### Mapping Products to Printful

Edit the `getPrintfulVariantId()` function in `webhook.php`:

```php
$mapping = [
    'essential-tee-black' => 'printful_variant_123',
    'premium-hoodie' => 'printful_variant_456',
    // Add your mappings
];
```

Get variant IDs from your Printful product catalog.

## Customization

### Change Colors

Edit CSS variables in `css/style.css`:

```css
:root {
    --color-black: #000000;
    --color-white: #ffffff;
    --color-gray-100: #f5f5f5;
    /* ... */
}
```

### Change Fonts

Update the Google Fonts link in HTML files:

```html
<link href="https://fonts.googleapis.com/css2?family=YourFont:wght@400;500;700&display=swap" rel="stylesheet">
```

And in CSS:

```css
:root {
    --font-primary: 'YourFont', sans-serif;
}
```

### Add Products

1. Copy `products/essential-tee.html` as a template
2. Update product details, images, and Snipcart data attributes
3. Add the new product card to `shop/index.html`
4. Add featured products to `index.html`

### Replace Placeholder Images

Replace Unsplash URLs with your actual product images:

```html
<img src="https://images.unsplash.com/photo-xxx" alt="Product">
```

Becomes:

```html
<img src="/images/your-product.jpg" alt="Product">
```

## Environment Variables

For production, set these environment variables:

| Variable | Description |
|----------|-------------|
| `PRINTFUL_API_KEY` | Your Printful API key |
| `SNIPCART_WEBHOOK_SECRET` | Optional webhook validation secret |

## Deployment Examples

### Netlify

```bash
# Install Netlify CLI
npm install -g netlify-cli

# Deploy
netlify deploy --prod
```

### Vercel

```bash
# Install Vercel CLI
npm install -g vercel

# Deploy
vercel --prod
```

### Traditional Hosting (Apache)

Upload files via FTP/SFTP. Ensure `.htaccess` allows PHP:

```apache
# .htaccess
<FilesMatch "\.php$">
    SetHandler application/x-httpd-php
</FilesMatch>
```

## Testing

### Test Mode

Use Snipcart test mode for development:
1. Use test API key
2. Test card: `4242 4242 4242 4242` (any future expiry, any CVV)

### Webhook Testing

Use [ngrok](https://ngrok.com) for local webhook testing:

```bash
ngrok http 80
# Use the https URL as your webhook endpoint
```

## Troubleshooting

### Cart Not Working

- Check that Snipcart API key is correct
- Ensure `data-item-url` matches the actual product page URL
- Check browser console for errors

### Variants Not Showing

- Verify custom field names match Snipcart configuration
- Ensure custom fields are defined in Snipcart dashboard

### Webhooks Failing

- Check `logs/webhook.log` for errors
- Verify Printful API key is set
- Ensure webhook URL is publicly accessible

## License

MIT License - Use freely for personal or commercial projects.

## Support

- [Snipcart Documentation](https://docs.snipcart.com/)
- [Printful API Documentation](https://www.printful.com/docs/api)
- [GitHub Issues](https://github.com/your-repo/issues) - for bug reports

---

Built with ❤️ for the print-on-demand community.