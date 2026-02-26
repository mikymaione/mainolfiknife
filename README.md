# mainolfiknife
Riccardo Mainolfi - Hand made knives

This repository contains the source code for [mainolfiknife](https://www.mainolfiknife.com/).

## 🛠️ Technology Stack
- **Static Site Generator:** [Jekyll](https://jekyllrb.com/);
- **Hosting:** GitHub Pages;
- **Environment:** Developed using Ruby and Bundler.

## 🛠️ Prerequisites & Setup

Before starting, make sure you have the following tools installed:

* **Code Editor:** [Download](https://code.visualstudio.com/)
* **Git:** [Download](https://git-scm.com/)

### 📥 Clone the Repository

Open your terminal and run the following command to download the code:

```bash
git clone https://github.com/mikymaione/mainolfiknife.git
```

## 🚀 Local Development
To run this project locally:

1. Install Jekyll and Bundler:
```bash
gem install jekyll bundler
```

2. Install project gems:
```bash
bundle install
```

3. Update your local copy (**Always pull the latest changes before starting Jekyll**):
```bash
git status
git pull
```

4. Start the local server:
```bash
bundle exec jekyll serve
```

## 🔄 Git Workflow

To save and upload your changes, use these commands:

1. **Check status:** 
```bash
git status
```
2. **Stage changes:**
```bash
git add .
```
3. **Commit changes:**
```bash
git commit -m "Explain the change you made"
```
4. **Push to GitHub:**
```bash
git push
```

## 🌐 Deployment

When you build the project, Jekyll generates a static website in the **`/_site`** folder.

> **Important:** The content of the `/_site` directory is what needs to be uploaded/published to your web server to make the site live.

## ⚖️ License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.