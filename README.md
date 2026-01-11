# Project of Budapest

## Overview

This repository contains a small **PHP (no framework)** web application developed for a university assignment.

The application models a simplified *community budgeting* portal where users can:

- browse **approved** projects by category,
- submit new projects (submitted as **pending**),
- vote on approved projects with **per-category limits**,
- revoke votes within a fixed voting window,
- and (as admin) approve or reject pending projects, plus view basic vote statistics.

Data persistence is implemented with simple **JSON files** (no database).

## Contents

```
.                                   
├── index.php                              p# Main page (project list + voting)
├── project.php                            p# Project details (access controlled)
├── project-add.php                        p# Submit new project (pending)
├── projects-own.php                       p# User's own projects
├── projects-admin.php                     p# Admin pending list
├── statistics.php                         p# Admin statistics (top votes)
├── login.php / register.php / logout.pp
├── helper.php / auth.php / config.php
├── storage.php                            p# Generic JSON storage layer (course-provided base)
├── projectStorage.php / voteStorage.php / userStorage.php
├── projects.json / votes.json / users.json
└── style.css
```

## Features

### Public (guest)
- List approved projects
- Filter by category
- Open a project details page

### Registered user
- Register + login + logout
- Submit a new project (validated form)
- Vote on approved projects (and see what you already voted for)
- Vote constraints:
  - max **1 vote per project**
  - max **3 votes per category**
  - voting and vote removal only within **14 days** after approval

### Admin
- List pending projects
- Approve / reject pending projects
- Statistics page:
  - overall top voted project
  - top 3 per category


## Demo accounts

The repository includes a pre-created admin user:

- username: `admin`
- password: `admin`

And two pre-created normal user for demonstration:

- username1: `feri`
- password1: `Wasd1234`
- username2: `sanyi`
- password2: `Wasd1234`

## Data storage

All data is stored as JSON:

- `users.json` – registered users (passwords are hashed)
- `projects.json` – projects and their status
- `votes.json` – votes (user id → project id)

If you want to reset the app state, replace these files with empty JSON objects:

```json
{}
```

(Do not delete the files, because the storage layer requires them to exist and be writable.)

## Setup & Run

1.  Open the folder in a code editor (e.g., VS Code).
2.  Use a local server (like the **Php Server** extension) to open `index.php`. 

## Screenshots

### Admin homepage

![Home](screenshots/admin_homepage.PNG)

### Submit a project page
![Submit](screenshots/submit_project.PNG)


