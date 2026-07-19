# Image & Icon Optimization Guide

This project is configured for faster loading:

## What's Already Done

- **Lazy loading**: Product images, cart, checkout, banners below the fold, and footer images use `loading="lazy"`.
- **Above-the-fold priority**: Logo and hero image use `fetchpriority="high"` and `decoding="async"`.
- **Preload**: Logo is preloaded in the main layout so it appears quickly.
- **Font Awesome**: Icons load asynchronously (`media="print"` then `onload="this.media='all'"`) so they don't block initial render.
- **Width/height**: Key images have explicit `width` and `height` to reduce layout shift (CLS).

## Further Optimizations (Optional)

### 1. Compress images in `public/images/`

Use tools to reduce file size before upload:

- **Online**: [Squoosh](https://squoosh.app/) – resize and export as WebP or optimized JPEG/PNG.
- **CLI**: 
  - `npx sharp-cli --input "public/images/**/*.{jpg,png}" --output public/images/ --format webp`
  - Or ImageMagick: `mogrify -resize 1200x -quality 85 public/images/*.jpg`

### 2. Use WebP with fallback

For critical images (logo, hero), you can serve WebP to supporting browsers and keep PNG/JPEG as fallback via `<picture>` in Blade.

### 3. Responsive images

For product and hero images, add `srcset` and `sizes` so smaller screens get smaller files. This requires generating multiple sizes (e.g. 400w, 800w, 1200w) or using a Laravel package (e.g. intervention/image, spatie/laravel-medialibrary).

### 4. CDN

Serve `public/images/` and `public/css/` from a CDN (e.g. Cloudflare, Bunny) and set `ASSET_URL` in `.env` to reduce latency.

### 5. Icon subset

Font Awesome is loaded async; for even smaller payload, use only the icons you need (e.g. [Font Awesome subset](https://fontawesome.com/docs/web/dig-deeper/subsetting)) or replace with inline SVGs for critical icons.
