# 🏛️ VAWC Complaint & Referral Management System

A full-stack web-based **Complaint and Referral Management System** developed as a **Final Year Academic Project** for BS Information Technology at Ghazi University, Dera Ghazi Khan (2021–2025).

The system is **inspired by the real operational workflow** of Violence Against Women Centers (VAWC) — government-supported organizations in Punjab, Pakistan that provide medical, legal, psychological, and police support to women victims of gender-based violence. The project was built purely for academic purposes to demonstrate full-stack web development skills.

---

## 📌 Problem Statement

VAWC-type organizations traditionally manage complaint registration and case tracking through **manual paper-based processes** — leading to delays, data loss, and difficulty tracking case progress across multiple departments. This system proposes a digital solution to streamline and organize that workflow.

---

## ✨ Key Features

- 🔐 **Secure Login System** — role-based login for each department
- 📋 **Complaint Registration** — complete case entry including victim, accused, and accompanying persons
- 🔄 **Inter-Department Referral Workflow** — cases route between departments with full history
- 📊 **Dynamic Dashboards with Charts** — daily, weekly, monthly, yearly case statistics
- 👁️ **Case Progress Tracking** — real-time status (In Progress / Referred / Disposed)
- 📁 **Complete Audit Trail** — full case history from registration to closure
- 👥 **Role-Based Access Control** — 5 department portals with separate permissions
- 📱 **Responsive UI** — Bootstrap 5, works on desktop and mobile

---

## 🏢 Department Roles

| Department | Function in System |
|---|---|
| **Front Desk Officer (FDO)** | Register complaints, refer cases, view all cases |
| **Medical** | View referred cases, add remarks, refer or dispose |
| **Police** | Track cases, update progress, refer or dispose |
| **Prosecution** | Handle legal cases, update status |
| **Mediation & Rehabilitation** | Handle mediation cases, update and close |

---

## 🗄️ Database Design

**7 normalized tables** with foreign key relationships:

| Table | Description |
|---|---|
| `complaints` | Core complaint record with unique case ID |
| `victims` | Detailed victim information |
| `accused` | Accused person details |
| `brought_by` | Information about person who brought victim |
| `referral` | Current referral status of each case |
| `referral_history` | Complete referral trail across departments |
| `users` | System users with department roles |

Database follows **1NF, 2NF, and 3NF normalization** principles to ensure data integrity and eliminate redundancy.

---

## 🛠️ Technologies Used

| Category | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5 |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP (Apache) |
| Database Tool | phpMyAdmin |
| Code Editor | VS Code |
| Version Control | Git & GitHub |
| Methodology | Agile SDLC |

---

## ⚙️ How to Run Locally

1. **Install XAMPP** from [apachefriends.org](https://www.apachefriends.org/)

2. **Clone this repository**
   ```bash
   git clone https://github.com/Muatar28/vawc-referral-system.git
   ```

3. **Copy project folder** into XAMPP htdocs directory
   ```
   C:/xampp/htdocs/vawc-referral-system
   ```

4. **Import the database**
   - Open phpMyAdmin → `localhost/phpmyadmin`
   - Create a new database named `vawc_db`
   - Import the `.sql` file from the `/database` folder

5. **Configure database connection**
   - Open `config/db.php`
   - Update database name, username, and password to match your local setup

6. **Start the project**
   - Start Apache and MySQL in XAMPP
   - Open browser → `localhost/vawc-referral-system`

---

## 📐 System Documentation

Complete academic documentation prepared for this project:

- ✅ Software Requirements Specification (SRS)
- ✅ Use Case Diagrams — for all 5 department modules
- ✅ Sequence Diagram
- ✅ Activity Diagrams
- ✅ Class Diagram
- ✅ Entity-Relationship (ER) Diagram
- ✅ Data Flow Diagrams (DFD — Level 0 and Level 1)

---

## 🧪 Testing

| Test Type | Description |
|---|---|
| Unit Testing | Each module tested individually |
| Integration Testing | Modules tested together |
| System Testing | Complete system tested as a whole |
| Acceptance Testing | Verified against original requirements |

---

## 📸 Screenshots

> *(Add screenshots of your dashboards here)*

---

## 👩‍💻 Developer

**Syeda Muatar Zahra Bukhari**
BS Information Technology — Ghazi University, DG Khan
2021 – 2025 | CGPA: 3.27 / 4.0

📧 muatarsaad@gmail.com
🔗 [LinkedIn](https://www.linkedin.com/in/muatarzahra-90671839b)
💻 [GitHub](https://github.com/Muatar28)

**Project Supervisor:** Madam Samina Naz
HOD — IT Department, Govt Post Graduate College for Women, DG Khan

---

## ⚠️ Disclaimer

This project was developed **purely for academic purposes** as a Final Year Project submission at Ghazi University, DG Khan. It is inspired by the general operational model of VAWC-type organizations for research and learning purposes only. It is not affiliated with, endorsed by, or commissioned by any government organization.

---

## 📄 License

This project is open source for **learning and reference purposes only.**
Please do not copy and submit as your own academic work.

---

> *"This project demonstrates how information technology can be applied to address real-world social challenges — digitizing and organizing sensitive case management processes to support the protection and empowerment of women."*
