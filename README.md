<div align="center">

```
███████╗ ██████╗  ██████╗ ███╗   ███╗██╗     ██╗███████╗███████╗
╚══███╔╝██╔═══██╗██╔═══██╗████╗ ████║██║     ██║██╔════╝██╔════╝
  ███╔╝ ██║   ██║██║   ██║██╔████╔██║██║     ██║█████╗  █████╗  
 ███╔╝  ██║   ██║██║   ██║██║╚██╔╝██║██║     ██║██╔══╝  ██╔══╝  
███████╗╚██████╔╝╚██████╔╝██║ ╚═╝ ██║███████╗██║██║     ███████╗
╚══════╝ ╚═════╝  ╚═════╝ ╚═╝     ╚═╝╚══════╝╚═╝╚═╝     ╚══════╝
```

### ⚡ *Transforme ta journée en quête.*

**Une Life Operating System gamifiée — tâches, habitudes, objectifs, journal et analytics en un seul endroit.**

---

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-3.x-FB70A9?style=for-the-badge&logo=livewire&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-3.x-38BDF8?style=for-the-badge&logo=tailwindcss&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)

</div>

---

## 🧭 Vue d'ensemble

**ZOOMLIFE** est une plateforme de productivité personnelle qui fusionne la gestion de tâches, le suivi d'habitudes, la gamification RPG et l'analyse comportementale dans une interface sombre et épurée.

Inspirée de **Notion**, **Habitica**, **TickTick** et **Linear**, elle ajoute une couche unique : un **moteur de scoring quotidien adaptatif** et un **système XP/niveaux** qui transforme chaque journée en aventure.

---

## 📸 Captures d'écran

<div align="center">
  <img src="screenshots/Dashbord.png" width="45%">
  <img src="screenshots/Planning.png" width="45%">
</div>

<div align="center">
  <img src="screenshots/Taches.png" width="45%">
  <img src="screenshots/Habitudes.png" width="45%">
</div>

<div align="center">
  <img src="screenshots/Objectifs.png" width="45%">
  <img src="screenshots/Analytics.png" width="45%">
</div>

<div align="center">
  <img src="screenshots/Journal.png" width="45%">
  <img src="screenshots/Calendrier.png" width="45%">
</div>

<div align="center">
  <img src="screenshots/Categoriers.png" width="45%">
</div>

<div align="center">
  <img src="screenshots/Profil.png" width="45%">
  <img src="screenshots/Profil2.png" width="45%">
</div>

---

## ✨ Fonctionnalités

### 📅 Planning & Tâches
- Timeline journalière avec navigation par date
- Priorités : Critique / Haute / Moyenne / Basse
- Types : Obligation, Réunion, Priorité, Bien-être, Routine
- Complétion avec attribution automatique d'XP
- Duplication, archivage, sous-tâches

### 🔥 Habitudes
- Grille hebdomadaire interactive
- Système de streaks avec records personnels
- Fréquence personnalisable par jours de la semaine
- Validation / annulation en un clic

### 🎯 Objectifs
- Hiérarchie 3 niveaux : Annuel → Mensuel → Hebdomadaire
- Barre de progression dynamique
- Métriques : manuel, compteur, pourcentage
- Alertes de délai imminente

### 📊 Score Quotidien sur 20
```
Score = (Complétion × 50%) + (Ponctualité × 25%) + (Tâches critiques × 25%)
Pénalité : -3 pts par tâche critique ignorée
Bonus    : +2 pts si 100% de complétion
```

### 🎮 Gamification RPG
- Système XP basé sur la priorité des tâches
- Progression de niveaux (150 XP × niveau)
- 7 badges de rareté Common → Legendary
- Modal Level Up avec animation

### 📝 Journal Personnel
- Bilan quotidien : positif / amélioration / ressenti
- Navigation par date avec historique
- Humeur et note personnelle
- Export CSV

### 📈 Analytics
- Score moyen sur 7 / 30 / 90 jours
- Graphique d'évolution (Chart.js)
- Répartition du temps par catégorie
- Insights comportementaux automatiques

### ⚡ Énergie & Surcharge
- Check-in énergie matinal (Faible / Moyenne / Élevée)
- Détection de surcharge prédictive
- Report automatique des tâches non-critiques

### 🗓️ Calendrier
- Vue mensuelle avec scores colorés
- Clic sur un jour → détail des tâches
- Légende : Or ≥18 · Vert ≥14 · Jaune ≥10 · Rouge <10

---

## 🛠️ Stack Technique

| Couche | Technologie |
|--------|------------|
| Backend | Laravel 12.x · PHP 8.2+ |
| Frontend réactif | Livewire 3 · Alpine.js 3 |
| CSS | Tailwind CSS 3 · Dark Mode |
| Graphiques | Chart.js |
| Base de données | MySQL 8.0+ |
| Architecture | MVC + Service Layer + Repository + DDD partiel |
| Patterns | Observers · Events · Listeners · Jobs · Policies |

---

## 📁 Architecture

```
app/
├── Domain/
│   ├── Analytics/Services/InsightEngine.php
│   ├── Gamification/Services/XpService.php
│   ├── Gamification/Services/LevelService.php
│   ├── Gamification/Services/BadgeService.php
│   ├── Habits/Services/HabitService.php
│   ├── Habits/Services/StreakService.php
│   ├── Overload/Services/OverloadDetector.php
│   ├── Scoring/Services/DailyScoreCalculator.php
│   └── Tasks/Services/TaskService.php
├── Livewire/
│   ├── Dashboard/     (Score, Énergie, Streaks, Insights, Surcharge)
│   ├── Planning/      (Timeline, TaskDrawer)
│   ├── Habits/        (HabitGrid)
│   ├── Journal/       (DailyJournal)
│   ├── Calendar/      (MonthCalendar)
│   └── Gamification/  (XpBar, LevelUpModal)
├── Models/            (User, Task, Habit, HabitLog, DailyLog, ...)
├── Observers/         (TaskObserver, HabitLogObserver)
├── Events/            (TaskCompleted, LevelUp, BadgeEarned)
└── Listeners/         (AwardXpOnTaskComplete, RecalculateDailyScore, ...)
```

---

## 🚀 Installation

### Prérequis

- PHP 8.2+
- Composer
- Node.js 18+
- MySQL 8.0+
- XAMPP / Laragon / Valet

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/ZOOMxx-123/ZOOMLIFE-.git
cd zoomlife

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=zoomlife
DB_USERNAME=root
DB_PASSWORD=

# 6. Migrer et seeder
php artisan migrate:fresh --seed

# 7. Compiler les assets
npm run build

# 8. Lancer le serveur
php artisan serve
```

Ouvre `http://127.0.0.1:8000` et connecte-toi avec :

```
Email    : demo@zoomlife.app
Mot de passe : password
```

---

## ⏰ Tâches CRON

```php
// routes/console.php
Schedule::command('tasks:send-reminders')->everyFifteenMinutes();
Schedule::command('habits:reset-streaks')->dailyAt('23:59');
Schedule::command('scores:process-daily')->dailyAt('23:30');
Schedule::command('reports:generate-weekly')->weeklyOn(7, '08:00');
```

Pour activer le scheduler en local :

```bash
php artisan schedule:work
```

---

## 🗃️ Schéma Base de Données

```
users           → level, xp, energy_level, theme_preference
tasks           → priority, type, status, scheduled_date, xp_earned
habits          → frequency (JSON), streak_current, streak_max
habit_logs      → status (done/missed/partial), logged_date
daily_logs      → calculated_score, manual_score, mood, journal_*
objectives      → timeframe, progress_percentage, metric_type
categories      → icon, color, is_system
badges          → condition (JSON), rarity, xp_reward
user_badges     → earned_at
energy_logs     → level (low/medium/high), logged_date
```

---

## 🎨 Design System

```css
/* Couleurs principales */
--primary     : #6366f1  /* Indigo 500  */
--bg          : #09090b  /* Zinc 950    */
--card        : #18181b  /* Zinc 900    */
--border      : #27272a  /* Zinc 800    */
--text        : #fafafa  /* Zinc 50     */
--muted       : #a1a1aa  /* Zinc 400    */

/* Priorités */
--critical    : #f43f5e  /* Rose 500    */
--high        : #f59e0b  /* Amber 500   */
--medium      : #38bdf8  /* Sky 400     */
--low         : #34d399  /* Emerald 400 */

/* Gamification */
--xp-gold     : #fbbf24  /* Amber 400   */
```

---

## 📸 Pages

| Page | Description |
|------|-------------|
| `/` | Dashboard avec widgets temps réel |
| `/planning/{date}` | Timeline journalière |
| `/tasks` | Liste filtrée de toutes les tâches |
| `/habits` | Grille hebdomadaire des habitudes |
| `/objectives` | Objectifs hiérarchisés |
| `/analytics` | Graphiques et KPIs |
| `/journal` | Journal personnel avec historique |
| `/calendar` | Calendrier mensuel scoré |
| `/categories` | Gestion des catégories |
| `/profile` | Profil, badges, préférences |

---

## 🏆 Système de Badges

| Badge | Rareté | Condition |
|-------|--------|-----------|
| Premier Pas | Common | 1 tâche complétée |
| Objectif Atteint | Common | 1er objectif accompli |
| Semaine Parfaite | Rare | 7 jours à 100% |
| Centurion | Rare | 100 tâches complétées |
| Maître des Habitudes | Epic | Streak de 30 jours |
| Niveau 10 | Epic | Atteindre le niveau 10 |
| Perfectionniste | Legendary | Score 20/20 sur 5 jours |

---

## 👨‍💻 Auteur

**ZOOMxx**

Projet réalisé dans le cadre de la formation **Technicien Spécialisé Développement Digital**  
à l'**ISTA El Hank — OFPPT**, Casablanca, Maroc.


<div align="center">

**⚡ ZOOMLIFE — Transforme ta journée en quête.**

*Construit avec Laravel · Livewire · Tailwind · Alpine.js*

</div>