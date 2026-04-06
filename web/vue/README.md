# BrightPath IELTS Landing Page

Landing page Vue 3 + Tailwind CSS cho study IELTS English, được thiết kế để tất cả section gọi qua JSON mock trước và có thể chuyển sang Drupal 10 API sau này.

## Stack

- Vue 3
- Vite
- Tailwind CSS

## Cấu trúc chính

- `public/mock-api/*.json`: dữ liệu giả lập cho từng section và phản hồi submit form.
- `src/config/settings.js`: nơi chọn provider `mock` hoặc `drupal`.
- `src/services/apiClient.js`: lớp dựng URL và gọi `GET` / `POST`.
- `src/services/contentService.js`: service tập trung cho toàn landing page.
- `src/components/*.vue`: từng section UI.

## Mock sections đang có

- Main menu
- Hero banner
- About us
- Service
- News
- Form contact
- Header
- Footer

## Chạy project

Yêu cầu máy có Node.js và npm.

```bash
npm install
npm run dev
```

## Chuyển sang Drupal 10

Mặc định app dùng mock:

```bash
VITE_CONTENT_PROVIDER=mock
```

Khi có API thật từ Drupal 10, chuyển sang:

```bash
VITE_CONTENT_PROVIDER=drupal
VITE_DRUPAL_BASE_URL=https://your-drupal-site.test
```

Sau đó cập nhật path endpoint trong `src/config/settings.js` cho đúng với REST resource hoặc JSON:API của Drupal 10.

## Gợi ý endpoint Drupal 10

- `/api/ielts-landing/site-shell`
- `/api/ielts-landing/main-menu`
- `/api/ielts-landing/hero-banner`
- `/api/ielts-landing/about-us`
- `/api/ielts-landing/services`
- `/api/ielts-landing/news`
- `/api/ielts-landing/contact-form`
- `/api/ielts-landing/footer`
- `/api/ielts-landing/contact-submit`
