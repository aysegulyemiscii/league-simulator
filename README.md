# League Simulator

A simple football league simulation built with **Laravel** and **Vue 3**.

This project simulates a small league where match results are generated week by week, standings are updated dynamically, and championship probabilities are calculated based on current points.

---

## ✨ Features

- Play matches **week by week** or **all weeks at once**
- Real-time **league standings**
- **Weekly match results**
- **Championship probability calculation**
- Reset league data
- Vue 3 reactive UI (no page refresh)
- Service-based backend architecture
- Loading spinner & empty states for better UX

---

## 🛠 Tech Stack

- **Backend:** Laravel
- **Frontend:** Vue 3 (CDN)
- **Database:** SQLite
- **Architecture:** Service Layer (LeagueService)

---

## ⚙️ Installation

```bash
git clone https://github.com/your-username/league-simulator.git
cd league-simulator
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

The application will be available at:
http://localhost:8000

Method	Endpoint	                            Description
POST	/api/league/play-next-week	            Play next unplayed week
POST	/api/league/play-all	                Play all remaining weeks
POST	/api/league/reset	                    Reset league data
GET	    /api/league/standings	                Get league standings
GET	    /api/league/weekly-results	            Get weekly match results
GET	    /api/league/championship-probabilities	Get championship probabilities

👤 Author

Ayşe Gül YEMİŞCİ
Senior Full Stack Developer