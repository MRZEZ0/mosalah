إعداد loqta.pro:
1) Firebase Console: أنشئ مشروعًا وأضف Web App وانسخ firebaseConfig إلى index.html.
2) Authentication > Sign-in method: فعّل Email/Password وأنشئ 3 مستخدمين (المدير ومحمد ويوسف).
3) Firestore: أنشئ قاعدة بيانات، وانشر محتوى firestore.rules.
4) في Firestore أنشئ collection اسمها users. لكل حساب أنشئ document ومعرّفه UID من Authentication:
   المدير: {name:"المدير", role:"admin", username:"admin"}
   محمد: {name:"محمد كوري", role:"technician", username:"mohamed"}
   يوسف: {name:"يوسف إبراهيم", role:"technician", username:"youssef"}
5) ارفع index.html إلى جذر GitHub repository وفعّل GitHub Pages من Settings > Pages.
6) أضف loqta.pro كـ Custom domain في Pages، ثم انسخ سجلات DNS التي يعرضها GitHub إلى Hostinger.
7) أضف loqta.pro إلى Firebase Authentication > Settings > Authorized domains.
تنبيه: ملفات users تُنشأ من Firebase Console فقط؛ لا يمكن للمستخدم ترقية نفسه إلى مدير. احتفظ بحساب المدير وكلمة مروره بأمان.
