# stackmar-technologies

## Overview
A premium web theme project targeting clients without an existing website, eCommerce site, or Shopify store. Provides static HTML pages and WordPress templates for a full site: Home, About, Contact, Services, Solutions, Case Studies, Blog, and more. All pages have static HTML fallbacks to avoid 404 errors.

## Features
- Responsive design built with Bootstrap 5
- Subtle animations using AOS library
- Complete navigation with header and footer components
- SEO‑friendly meta tags and semantic HTML
- Ready‑to‑deploy static HTML files
- WordPress theme templates for dynamic use

## Project Structure
- `front-page.php`, `page-about.php`, `page-contact.php`, `page-services.php`, `archive-case-study.php`, `single-case-study.php`, `home.php`, `single.php` (WordPress template files)
- `about.html`, `contact.html`, `services.html`, `solutions.html`, `solution-details.html`, `single.html` (static HTML fallbacks)
- `assets/` – CSS, JavaScript, images, fonts
- `README.md` – this documentation

## Installation / Deployment
1. Clone the repository.
2. For a static site, copy all `.html` files (plus the `assets/` folder) to your web root.
3. For WordPress, place the PHP template files into a theme folder and activate the theme via the WordPress admin.
4. Verify that the `assets/` directory is publicly accessible.

## Usage
Open `index.html` (or the WordPress front page) in a browser to view the homepage. The navigation menu links to all other pages.

## Contributing
Contributions are welcome. Feel free to submit pull requests for new pages, design improvements, or bug fixes.

## License
MIT License.
