# 🎓 UniGuide – Your Guide to Higher Education in Bahrain

UniGuide is a web-based platform designed to help students in Bahrain explore universities, discover academic programs, and find scholarship opportunities. It brings university information and academic guidance together in one place, making it easier for students to explore their options and make informed decisions about their educational future.

The platform combines a university and scholarship directory with AI-powered major recommendations, an academic chatbot, and a management system for university representatives and administrators.

---

## ✨ Key Features

### 🏛️ University Discovery
- Browse universities across Bahrain through a centralized directory.
- Explore university profiles and available colleges.
- Discover the majors offered by each college.
- View university information, descriptions, and other academic details.

### 🎓 Scholarship Finder
- Browse available scholarship opportunities.
- Filter scholarships based on GPA requirements.
- View scholarship details and eligibility information.
- Find opportunities that match academic qualifications.

### 🧠 AI-Powered Major Recommendation
- Complete the **Find Your Major** questionnaire, consisting of 21 questions.
- Evaluate personal interests, skills, and preferences across different areas.
- Receive personalized major recommendations based on answers.
- View the top three recommended majors.
- Uses a combination of cosine similarity and a Decision Tree model to generate recommendations.
- Allows students to provide feedback on their recommendations.

### 💬 AI Academic Chatbot
- Ask questions about university majors and academic pathways.
- Discover which universities offer specific majors.
- Explore available majors at different universities.
- Compare two academic majors.
- Get simplified explanations of different fields of study.
- Provides answers using UniGuide's database and an AI-powered assistant.

### 🌐 Bilingual Interface
- Supports English and Arabic.
- Allows users to switch between languages.
- Provides translated interface content and academic information.

### ⚙️ Management Dashboard

A dedicated management area for administrators and university representatives.

**Administrator features:**
- Manage university information.
- Add and manage colleges and majors.
- Manage scholarship listings.
- Review and approve university representative registrations.
- Review and approve or reject submitted content changes.
- Manage user accounts and access.
- Monitor platform activity and chatbot interactions.
- View platform insights and statistics.

**University representative features:**
- Access their university's management area.
- Update university information.
- Add and manage colleges and majors.
- Submit changes for administrator review.
- Track submitted content changes.

---

## 🛠️ Technologies Used

| Category | Technologies |
|---|---|
| Backend | PHP, Laravel 12 |
| Frontend | HTML5, CSS3, JavaScript |
| Templating | Laravel Blade |
| Styling | Tailwind CSS 4 |
| Database | SQLite (local development) |
| AI & Machine Learning | Python, Scikit-learn, Pandas, NumPy |
| AI API | FastAPI |
| Machine Learning Models | Cosine Similarity, Decision Tree |
| AI Chatbot | Ollama, Llama 3.2 |
| Frontend Build Tool | Vite |
| Version Control | Git, GitHub |

---

## 🧠 How the Recommendation System Works

UniGuide's major recommendation system evaluates students through a questionnaire containing 21 questions covering different personal interests and abilities.

The answers are converted into numerical values and sent to the Python AI service.

The recommendation process uses two approaches:

1. **Cosine Similarity:** Compares the student's answers with the characteristics associated with different academic majors and identifies the closest matches.
2. **Decision Tree:** Provides an additional recommendation based on a trained machine learning model.

The system uses the similarity score to determine which recommendation to return, with the Decision Tree providing an alternative when the similarity score is below the defined threshold.

Students receive their top three major recommendations, helping them explore academic fields that align with their interests and preferences.

---

## 📂 Project Structure

```text
UniGuide/
│
├── AI-Services/
│   ├── AI_model.py
│   ├── main.py
│   ├── majors.csv
│   ├── model.pkl
│   └── requirements.txt
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   ├── Models/
│   └── Services/
│
├── config/
│   └── questionnaire.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── public/
│   ├── images/
│   └── Videos/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── deploy/
│   └── oracle/
│
├── composer.json
├── package.json
└── README.md
```

---

## 🌍 Deployment

UniGuide includes deployment scripts and configuration files for hosting the Laravel application and Python AI service on Oracle Cloud.

UniGuide Deployed Link: 

---

## 👥 Project Team

Developed as a university senior project by:
- **Rawan Aqeel** – [GitHub](https://github.com/rawanUOB) | [LinkedIn](https://www.linkedin.com/in/rawan-almahoozi-b0a82a364/)
* Intisar Hussain - [LinkedIn](https://www.linkedin.com/in/intisar-abdulla67?lipi=urn%3Ali%3Apage%3Ad_flagship3_profile_view_base_contact_details%3BYvGJL%2Bu1RjmH4XayFTfMnw%3D%3D) | [Github](https://github.com/intisarHJM)
- **Sara Bader** – [GitHub](https://github.com/Sarabader11)

---

## 📚 Acknowledgements

- [Laravel Documentation](https://laravel.com/docs)
- [Scikit-learn Documentation](https://scikit-learn.org/stable/)
- [FastAPI Documentation](https://fastapi.tiangolo.com/)
- [Ollama](https://ollama.com/)

---

**UniGuide – Helping students discover their academic future. 🎓**
