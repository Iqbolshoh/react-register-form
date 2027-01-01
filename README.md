# 📝 React Register Form

![React](https://img.shields.io/badge/React-18-61DAFB?style=flat-square&logo=react&logoColor=black)
![TypeScript](https://img.shields.io/badge/TypeScript-5-3178C6?style=flat-square&logo=typescript&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-JSON_API-777BB4?style=flat-square&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

A student registration app for a university IT centre's programming courses. Students fill in one form (personal details, study info, skill levels, laptop, course), the data is stored by a tiny PHP JSON backend, and an admin panel lists, filters, exports and deletes the registrations. The interface is in Uzbek.

## 📑 Table of Contents

- [✨ Features](#-features)
- [📸 Screenshots](#-screenshots)
- [🧭 How It Works](#-how-it-works)
- [🚀 Getting Started](#-getting-started)
- [🗂 Structure](#-structure)
- [🛠 Tech Stack](#-tech-stack)
- [🤝 Contributing](#-contributing)
- [📄 License](#-license)
- [📬 Connect with Me](#-connect-with-me)

## ✨ Features

- 🧾 **One-page registration form**: last name, first name, father's name, age and an auto-formatted `+998 (XX) XXX-XX-XX` phone number.
- 🎓 **Study info**: current year (1–4) and faculty direction from a dropdown.
- 📊 **Skill levels**: programming and English level as four clickable cards (beginner → advanced).
- 💻 **Laptop question**: a big yes/no choice, needed for the lessons.
- 📚 **Course cards**: C++ basics, Frontend and Backend, each with duration, monthly price, level and topics.
- ✅ **Success screen** with the student's name and a "register again" button; the submit button stays disabled until every field is filled.
- 💾 **PHP JSON backend**: `save-student.php` appends to `students.json`, `delete-student.php` removes an entry, both behind a daily CSRF token.
- 🛠️ **Admin panel** at `/admin`: stats cards, search by name or phone, 8 filters (course, direction, levels, laptop, score, age, date), a detail modal, "copy full name", delete, auto-refresh every 30 s and a JSON export.
- 📱 **Responsive** layout from 390 px phones to wide desktops.

## 📸 Screenshots

### 🧾 Registration

| Landing | Success screen |
| :---: | :---: |
| ![Landing](./screenshots/home-desktop.webp) | ![Success](./screenshots/success-desktop.webp) |
| **Filled form, part 1** | **Filled form, part 2** |
| ![Filled form, top](./screenshots/form-filled-desktop-1.webp) | ![Filled form, bottom](./screenshots/form-filled-desktop-2.webp) |

<p align="center"><b>Course selection</b><br><img src="./screenshots/course-selection-desktop.webp" alt="Course selection" width="49%"></p>

### 🛠️ Admin panel

| Login | Wrong password |
| :---: | :---: |
| ![Admin login](./screenshots/admin-login-desktop.webp) | ![Login error](./screenshots/admin-login-error-desktop.webp) |
| **Dashboard** | **Filters** |
| ![Dashboard](./screenshots/admin-dashboard-desktop.webp) | ![Filters](./screenshots/admin-filters-desktop.webp) |

<p align="center"><b>Student details</b><br><img src="./screenshots/admin-student-detail-desktop.webp" alt="Student details" width="49%"></p>

### 📱 Mobile

| Form | Course cards | Admin login | Dashboard |
| :---: | :---: | :---: | :---: |
| <img src="./screenshots/home-mobile.webp" alt="Mobile form" width="200"> | <img src="./screenshots/form-filled-mobile.webp" alt="Mobile course cards" width="200"> | <img src="./screenshots/admin-login-mobile.webp" alt="Mobile admin login" width="200"> | <img src="./screenshots/admin-dashboard-mobile.webp" alt="Mobile dashboard" width="200"> |

> The admin screenshots use made-up demo students.

## 🧭 How It Works

1. 📝 The student opens `/`, fills in every section and picks a course.
2. 🔑 On submit the app asks `get-csrf-token.php` for today's token and posts the form to `save-student.php`.
3. 💾 PHP escapes the values, adds an id, date, IP and user agent, and appends the entry to `public/students.json`.
4. 🛠️ The admin opens `/admin`, signs in and sees every registration, with search, filters, details, delete and a JSON export.

## 🚀 Getting Started

### Requirements

- Node.js **18+** and npm
- PHP **8+** (only for saving and deleting registrations)

### 1️⃣ Clone and install

```bash
git clone https://github.com/Iqbolshoh/react-register-form.git
cd react-register-form
npm ci
```

### 2️⃣ Run in development

The Vite dev server forwards `save-student.php` and `delete-student.php` to `localhost:3000`, so start PHP there first:

```bash
php -S localhost:3000 -t public   # terminal 1
npm run dev                       # terminal 2
```

Open <http://localhost:5173> for the form and <http://localhost:5173/admin> for the admin panel.

### 3️⃣ Build for production

```bash
npm run build
```

Upload `dist/` to a host with PHP, and make `students.json` writable by the web server. Route unknown paths to `index.html` so `/admin` works.

> ⚠️ The admin login is checked in the browser (`src/pages/AdminPage.tsx`). Change it before you deploy.

## 🗂 Structure

```
react-register-form/
├── public/
│   ├── save-student.php       # Appends a registration to students.json
│   ├── delete-student.php     # Removes a registration by id
│   ├── get-csrf-token.php     # Daily CSRF token
│   ├── students.json          # Data file (starts as [])
│   └── iqbolshoh.svg, it.jpg  # Logos
├── src/
│   ├── components/
│   │   ├── RegistrationForm.tsx   # The whole form + success screen + footer
│   │   ├── FormField.tsx          # Text/number/phone input with formatting
│   │   ├── SelectField.tsx        # Styled dropdown
│   │   ├── SkillLevelSelect.tsx   # Four level cards
│   │   ├── NotebookQuestion.tsx   # Laptop yes/no
│   │   ├── CourseSelection.tsx    # Course cards
│   │   ├── AdminDashboard.tsx     # Stats, filters, list, detail modal
│   │   ├── LogoHeader.tsx         # Logos and university title
│   │   └── SecurityProvider.tsx   # Right-click/devtools key blocking
│   ├── pages/AdminPage.tsx        # Admin login + layout
│   ├── utils/storage.ts           # Calls to the PHP API
│   ├── App.tsx                    # Routes: / and /admin
│   └── main.tsx
├── screenshots/                   # Images used in this README
├── tailwind.config.js             # Custom animations and shadows
└── vite.config.ts                 # Dev proxy for the PHP files
```

## 🛠 Tech Stack

![React](https://img.shields.io/badge/React-61DAFB?style=for-the-badge&logo=react&logoColor=black)
![TypeScript](https://img.shields.io/badge/TypeScript-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)

- **Frontend:** React 18, TypeScript, React Router 7, Tailwind CSS 3, Lucide icons, Vite 5
- **Backend:** plain PHP scripts with a JSON file as storage

## 🤝 Contributing

Contributions are welcome! A few ideas:

- 🌍 Russian and English versions of the form;
- 🗄️ a real database instead of the JSON file;
- 📤 CSV/Excel export in the admin panel;
- 📨 a Telegram notice for every new registration.

1. Fork the repository.
2. Create a branch: `git checkout -b feature/my-idea`.
3. Commit your changes: `git commit -m "Add my idea"`.
4. Push the branch and open a pull request.

## 📄 License

This project is open source under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and talking about tech, business and creative ideas. Let's connect!

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
