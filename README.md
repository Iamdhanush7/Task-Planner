# 📋 Task Planner

**Task Planner** is a personal project built to simplify task management using core PHP and shell scripting. It allows users to create, track, and manage tasks with features like email subscriptions and automated updates via cron jobs — all without relying on a database.

## 🚀 Features

- 🗂 Task creation and lightweight management  
- 📧 Email subscription and verification system  
- 🔁 Cron-based automation for sending updates  
- ✅ Simple admin panel for reviewing tasks/subscriptions  
- 📂 File-based storage for easy deployment  

## 🛠️ Built With

- PHP  
- Shell scripting  
- Flat files (TXT) for data persistence  

## 📌 How to Use

1. Clone this repository:
   ```bash
   git clone https://github.com/your-username/task-planner.git
   ```

2. Point your local or hosted web server to the `/src` directory.

3. Use the setup script to configure cron:
   ```bash
   bash src/setup_cron.sh
   ```

4. Open `index.php` in a browser to start adding and managing tasks.

## 🗃 Key Files

- `index.php` – User-facing task interface  
- `admin.php` – Admin dashboard  
- `cron.php` – Sends scheduled updates  
- `mailer.php` – Handles email logic  
- `tasks.txt` – Stores the task list  
- `subscribers.txt` – Stores email subscribers  
- `setup_cron.sh` – Cron automation setup  

## 💡 About This Project

This project was created by **Dhanush U** as a hands-on way to apply PHP scripting, file-based data handling, and basic automation. It’s meant for personal use or as a starting point for lightweight productivity tools.