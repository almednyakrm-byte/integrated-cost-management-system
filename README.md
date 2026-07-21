# نظام إدارة التكاليف المتكامل (تتبع، إدارة، تقرير)
==========================

### Overview & Project Purpose

نظام إدارة التكاليف المتكامل (تتبع، إدارة، تقرير) هو تطبيق مفتوح المصدر يهدف إلى تسهيل إدارة التكاليف في الشركات والمنظمات. يتيح هذا النظام تتبع وتحليل التكاليف، وإدارة الميزانية، وتقديم تقارير مفصلة عن التكاليف.

### Project Structure Mapping


.
├── app
│   ├── controllers
│   ├── models
│   ├── repositories
│   ├── services
│   └── utils
├── config
│   ├── database
│   ├── environment
│   └── server
├── docker
│   ├── docker-compose.yml
│   ├── dockerfile
│   └── environment
├── migrations
│   └── 001_create_tables.sql
├── package.json
├── README.md
└── src
    ├── app.js
    ├── index.js
    └── server.js


### Step-by-Step Instructions on Running the Environment using Docker-compose up

1. تأكد من أن لديك Docker و Docker Compose مثبتين على جهازك.
2. افتح المجلد الرئيسي للโครงการ في terminal.
3. استخدم الأمر التالي لتشغيل environment باستخدام Docker Compose:
bash
docker-compose up -d

4. بعد تشغيل environment، استخدم الأمر التالي لتشغيل container:
bash
docker-compose exec app bash

5. داخل container، استخدم الأمر التالي لتشغيل server:
bash
node src/server.js

6. الآن، يمكنك الوصول إلى تطبيق النظام عن طريق فتح متصفح ويب ومرور على `http://localhost:3000`.

### Listing of Modules, Tables, and Roles

#### Modules

*   تتبع التكاليف
*   إدارة الميزانية
*   تقديم تقارير

#### Tables

*   `costs`: يحتوي على جميع التكاليف
*   `budgets`: يحتوي على الميزانيات
*   `reports`: يحتوي على التقارير

#### Roles

*   `admin`: يمتلك صلاحيات إدارية كاملة
*   `user`: يمتلك صلاحيات إدارية محدودة

### Contact Developer Details

*   **Developer Name:** [Your Name]
*   **Email:** [your email]
*   **Phone:** [your phone number]
*   **LinkedIn:** [your LinkedIn profile]

### License

نظام إدارة التكاليف المتكامل (تتبع، إدارة، تقرير) هو تطبيق مفتوح المصدر، ويمكنك استخدامة مجانًا. ومع ذلك، يرجى الإشارة إلى المطورين في أي استخدام أو تطبيق للنظام.

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
