# Student Registration & Application Portal

A responsive Student Registration Web Application built with **HTML5**, **CSS3**, **JavaScript**, **online jQuery (CDN)**, and **PHP**.

## Project Files

- `index.html` — Student registration form (Personal Details, Academic Information, Technical Skills, Residential Address, Declaration) loading online jQuery (`https://code.jquery.com/jquery-3.7.1.min.js`).
- `styles.css` — Modern responsive styling, validation state styling, and print-friendly layout (`@media print`).
- `script.js` — Client-side validation, live completion progress bar, calculated age preview, character counter, and submit handling powered by jQuery.
- `submit.php` — Server-side PHP validation, XSS sanitization (`htmlspecialchars`), unique Application Reference ID generation, and formatted confirmation summary output.
- `Dockerfile` — Container setup (`php:8.3-apache`) for instant cloud deployment on Render, Railway, or Fly.io.

---

## Hosting on a Cloud Platform

### Option 1: Deploy on Render (Free Tier via GitHub + Docker)

1. Push the contents of `D:\StudentRegistration` to a GitHub repository:
   ```bash
   cd D:\StudentRegistration
   git init
   git add .
   git commit -m "Initial student registration web app"
   git branch -M main
   git remote add origin https://github.com/<your-username>/<your-repo>.git
   git push -u origin main
   ```
2. Sign in to [Render](https://render.com/) and click **New +** -> **Web Service**.
3. Connect your GitHub repository.
4. Set **Language / Runtime** to **Docker** (Render detects the `Dockerfile` automatically).
5. Choose the **Free** instance type and click **Create Web Service**.
6. Once deployed, Render gives you a live public URL (e.g., `https://student-registration.onrender.com`).

### Option 2: Deploy on InfinityFree / AwardSpace (Traditional PHP Hosting)

1. Create a free hosting account on [InfinityFree](https://www.infinityfree.com/) or [AwardSpace](https://www.awardspace.com/).
2. Open the **File Manager** (or connect via FTP) and navigate to the `htdocs/` directory.
3. Upload `index.html`, `styles.css`, `script.js`, and `submit.php` directly into `htdocs/`.
4. Open your assigned domain/subdomain in the browser to test the live form and submission output.

---

## Running Locally (Optional)

If PHP or XAMPP is installed locally:

```bash
cd D:\StudentRegistration
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.
